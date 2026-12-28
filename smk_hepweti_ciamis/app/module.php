<?php
// Generic secure CRUD helper. Each module defines its own fields and table.
function render_module(PDO $pdo, string $title, string $table, array $fields, string $order='id DESC', string $rowNumberLabel='#'): void {
    require_login();
    $isAdmin = current_user()['role']==='admin';
    $message = '';
    $fileFields = array_filter($fields, fn($meta) => ($meta['type'] ?? 'text') === 'file');
    if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_record'])) {
        if (!$isAdmin) { http_response_code(403); exit('Hanya admin yang dapat mengubah data.'); }
        $id=(int)($_POST['id']??0); $data=[];
        $existingRecord = [];
        if ($id > 0 && $fileFields) {
            $existingStmt = $pdo->prepare("SELECT * FROM `$table` WHERE id=?");
            $existingStmt->execute([$id]);
            $existingRecord = $existingStmt->fetch() ?: [];
        }
        foreach($fields as $key=>$meta) {
            if (($meta['type'] ?? 'text') === 'file') {
                $upload = $_FILES[$key] ?? null;
                $uploadError = is_array($upload) ? ($upload['error'] ?? null) : null;
                if ($upload === null || $uploadError === UPLOAD_ERR_NO_FILE) {
                    $v = $existingRecord[$key] ?? null;
                } elseif (
                    !is_array($upload) ||
                    $uploadError !== UPLOAD_ERR_OK ||
                    !isset($upload['tmp_name']) ||
                    !is_string($upload['tmp_name']) ||
                    !is_uploaded_file($upload['tmp_name'])
                ) {
                    $message = 'Foto gagal diunggah. Silakan pilih ulang file foto.';
                    break;
                } else {
                    $fileSize = filesize($upload['tmp_name']);
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($upload['tmp_name']);
                    $mimeTypes = $meta['mime_types'] ?? [];
                    $maxSize = (int)($meta['max_size'] ?? 5 * 1024 * 1024);

                    if ($fileSize === false || $fileSize > $maxSize) {
                        $message = 'Ukuran foto maksimal 5 MB.';
                        break;
                    }
                    if (!is_string($mimeType) || !isset($mimeTypes[$mimeType])) {
                        $message = 'Format foto tidak didukung.';
                        break;
                    }

                    $relativeDirectory = trim((string)($meta['upload_dir'] ?? ''), '/\\');
                    $uploadDirectory = dirname(__DIR__).DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativeDirectory);
                    if ($relativeDirectory === '') {
                        $message = 'Folder penyimpanan foto tidak valid.';
                        break;
                    }
                    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
                        $message = 'Folder penyimpanan foto tidak dapat dibuat.';
                        break;
                    }

                    $fileName = bin2hex(random_bytes(16)).'.'.$mimeTypes[$mimeType];
                    if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory.DIRECTORY_SEPARATOR.$fileName)) {
                        $message = 'Foto tidak dapat disimpan. Periksa izin folder penyimpanan.';
                        break;
                    }
                    $v = str_replace('\\', '/', $relativeDirectory).'/'.$fileName;
                }
            } else {
                $v = post_string($key);
            }
            if (($meta['required']??false) && $v==='') { $message='Field '.$meta['label'].' wajib diisi.'; break; }
            $data[$key]=$v===''?null:$v;
        }
        if (!$message) {
            if ($id>0) {
                $sets=implode(',',array_map(fn($k)=>"`$k`=?",array_keys($data)));
                $stmt=$pdo->prepare("UPDATE `$table` SET $sets WHERE id=?");
                $stmt->execute([...array_values($data),$id]); audit_log($pdo,'UPDATE',$table.' #'.$id);
            } else {
                $cols=implode(',',array_map(fn($k)=>"`$k`",array_keys($data)));
                $marks=implode(',',array_fill(0,count($data),'?'));
                $stmt=$pdo->prepare("INSERT INTO `$table` ($cols) VALUES ($marks)");
                $stmt->execute(array_values($data)); audit_log($pdo,'CREATE',$table);
            }
            flash('Data berhasil disimpan.'); header('Location: '.url($_GET['page'])); exit;
        }
    }
    if (isset($_GET['delete'])) {
        if (!$isAdmin) { http_response_code(403); exit('Hanya admin yang dapat menghapus data.'); }
        $stmt=$pdo->prepare("DELETE FROM `$table` WHERE id=?"); $stmt->execute([(int)$_GET['delete']]);
        flash('Data berhasil dihapus.'); header('Location: '.url($_GET['page'])); exit;
    }
    $edit=null;
    if (isset($_GET['edit'])) { $s=$pdo->prepare("SELECT * FROM `$table` WHERE id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch(); }
    $rows=$pdo->query("SELECT * FROM `$table` ORDER BY $order LIMIT 300")->fetchAll();
    page_title($title);
    if ($message) echo '<div class="alert alert-danger">'.e($message).'</div>';
    ?>
    <div class="panel">
      <div class="panel-heading"><div><h5><?=e($title)?></h5><small>Kelola dan pantau data <?=e(strtolower($title))?>.</small></div><span class="count-badge"><?=count($rows)?> data</span></div>
      <?php if($isAdmin): ?>
      <form method="post" class="record-form" <?= $fileFields ? 'enctype="multipart/form-data"' : '' ?>>
       <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="save_record" value="1"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>">
       <div class="row g-3">
       <?php foreach($fields as $key=>$meta): ?><div class="col-md-4">
        <label class="form-label"><?=e($meta['label'])?> <?=($meta['required']??false)?'<span class="text-danger">*</span>':''?></label>
        <?php if(($meta['type']??'text')==='select'): ?>
          <select class="form-select" name="<?=e($key)?>" <?=($meta['required']??false)?'required':''?>><option value="">Pilih...</option><?php foreach($meta['options'] as $v=>$l): ?><option value="<?=e($v)?>" <?=((string)($edit[$key]??'')===(string)$v)?'selected':''?>><?=e($l)?></option><?php endforeach; ?></select>
        <?php elseif(($meta['type']??'text')==='textarea'): ?><textarea class="form-control" name="<?=e($key)?>" rows="2"><?=e($edit[$key]??'')?></textarea>
        <?php elseif(($meta['type']??'text')==='file'): ?>
          <input class="form-control" type="file" name="<?=e($key)?>" accept="<?=e($meta['accept'] ?? '')?>" <?=($meta['required']??false)?'required':''?>>
          <?php
          $storedPath = (string)($edit[$key] ?? '');
          $uploadDirectory = trim((string)($meta['upload_dir'] ?? ''), '/');
          $fileName = basename($storedPath);
          if (($meta['display'] ?? '') === 'image' && $uploadDirectory !== '' && strpos($storedPath, $uploadDirectory.'/') === 0 && $fileName !== ''):
          ?>
          <img class="module-image-preview" src="<?=e(BASE_URL.'/'.$uploadDirectory.'/'.rawurlencode($fileName))?>" alt="<?=e($meta['label'])?>">
          <?php endif; ?>
          <small class="form-text text-muted">JPG, PNG, atau WebP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti foto.</small>
        <?php else: ?><input class="form-control" type="<?=e($meta['type']??'text')?>" name="<?=e($key)?>" value="<?=e($edit[$key]??'')?>" <?=($meta['required']??false)?'required':''?>><?php endif; ?>
       </div><?php endforeach; ?>
       </div><div class="mt-3 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-check2-circle"></i> <?= $edit?'Perbarui':'Simpan Data' ?></button><?php if($edit): ?><a class="btn btn-light" href="<?=e(url($_GET['page']))?>">Batal</a><?php endif; ?></div>
      </form><hr>
      <?php endif; ?>
      <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th><?=e($rowNumberLabel)?></th><?php foreach($fields as $m): ?><th><?=e($m['label'])?></th><?php endforeach; ?><?php if($isAdmin): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody>
      <?php foreach($rows as $i=>$r): ?><tr><td><?=($i+1)?></td><?php foreach($fields as $k=>$m): ?><td>
      <?php if (($m['display'] ?? '') === 'image' && !empty($r[$k])):
          $storedPath = (string)$r[$k];
          $uploadDirectory = trim((string)($m['upload_dir'] ?? ''), '/');
          $fileName = basename($storedPath);
          if ($uploadDirectory !== '' && strpos($storedPath, $uploadDirectory.'/') === 0 && $fileName !== ''): ?>
          <img class="module-image-thumb" src="<?=e(BASE_URL.'/'.$uploadDirectory.'/'.rawurlencode($fileName))?>" alt="<?=e($m['label'])?>">
          <?php else: ?>-<?php endif; ?>
      <?php else: ?><?=e($r[$k]??'-')?><?php endif; ?>
      </td><?php endforeach; ?><?php if($isAdmin): ?><td class="text-nowrap"><a class="btn btn-sm btn-light" href="<?=e(url($_GET['page']).'&edit='.$r['id'])?>"><i class="bi bi-pencil"></i></a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')" href="<?=e(url($_GET['page']).'&delete='.$r['id'])?>"><i class="bi bi-trash"></i></a></td><?php endif; ?></tr><?php endforeach; ?>
      <?php if(!$rows): ?><tr><td colspan="<?=count($fields)+2?>" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
      </tbody></table></div>
    </div>
    <?php layout_footer();
}
