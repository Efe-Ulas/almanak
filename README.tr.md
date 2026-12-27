# Almanak (WordPress Eklentisi)

[English](README.md) | **Türkçe**

Yıllık almanak dosyalarını ayrı bir yazı türü olarak hazırlamak ve yayımlamak için.

## Gereksinimler

WordPress 7.0+, PHP 8.3+

## Hazır HTML almanakları yükleme

**Almanaklar → HTML Yükle** ekranında dosyaları ortam kütüphanesinden ya da bilgisayarınızdan seçin (birden fazla olabilir).

- **Düzenlenebilir yazıya dönüştür (önerilen):** bölümler, kartlar, tablolar, grafikler, kronoloji, arşiv ve dipnotlar bloklara çevrilir. Tanınmayan parça "Özel HTML" bloğu olarak kalır.
- **Olduğu gibi:** sayfa kendi tasarımıyla gösterilir; tema uygulanmaz.

Aynı adlı dosyayı yeniden eklemek içeriği dosyadakiyle değiştirir. Yalnızca "filtrelenmemiş HTML" yetkisi olanlar yükleyebilir.

## Görünüm

**Ayarlar → Okuma → Almanak görünümü:** *Site teması* (varsayılan) ya da *Almanak tasarımı*. Her almanak için editördeki künyeden ayrıca seçilebilir. Fontlar temadan gelir; Almanak tasarımında yalnızca blok temaların bildirdiği fontlar alınabilir, klasik temalarda sistem fontu kullanılır. Site temasında bölüm menüsü başlığın altında durur; `/almanaklar/` temanın üst ve alt bilgisiyle kartlı dizini gösterir.

## Kullanım

1. **Almanaklar → Yeni Almanak**: bölüm iskeleti hazır gelir.
2. Kenar çubuğundaki **Almanak künyesi**nden yıl, inceleme dönemi ve yayıncıyı girin; **Özet** başlığın altında görünür.
3. Görseller için WordPress'in **Görsel** bloğunu (büyütme: "Tıklayınca büyüt"), alıntılar için **Alıntı**, dipnotlar için editörün **Dipnot** özelliğini kullanın.
4. Dizin `/almanaklar/` adresindedir. **Ayarlar → Okuma** altından almanaklar ana sayfa ve RSS akışına da alınabilir.

Eklenti silindiğinde almanaklar veritabanında kalır.

## Geliştirme

```sh
sh tests/run.sh
php tools/extract-strings.php && python3 tools/build-catalog.py   # İngilizcesi: tools/en_US.py
```

Sürüm: sürümü yükseltin, CHANGELOG'a yazın, `git tag vX.Y.Z && git push origin vX.Y.Z`.

Eklenti GPL-3.0-or-later.
