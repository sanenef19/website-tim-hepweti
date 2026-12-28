from PIL import Image

img = Image.open("assets/logo.png").convert("RGBA")
data = []
for r, g, b, a in img.getdata():
    if r > 235 and g > 235 and b > 235:
        data.append((255, 255, 255, 0))
    else:
        data.append((r, g, b, a))
img.putdata(data)
img = img.crop(img.getbbox())
img.save("assets/logo2.png")
print("SELESAI", img.size)
