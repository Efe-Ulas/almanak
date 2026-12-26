# Almanak (WordPress Eklentisi)

[English](README.md) | **Türkçe**

Yıllık almanak dosyalarını ayrı bir yazı türü olarak hazırlamak ve yayımlamak için.

## Gereksinimler

WordPress 7.0+, PHP 8.3+

## Hazır HTML almanakları yükleme

**Almanaklar → HTML Yükle** ekranında dosyaları ortam kütüphanesinden ya da bilgisayarınızdan seçin (birden fazla olabilir). Her biri `/almanak/dosya-adi/` adresinde olduğu gibi yayımlanır ve `/almanaklar/` dizinine girer; dosyalar arasındaki bağlantılar yeni adreslere çevrilir. Aynı adlı dosyayı yeniden yüklemek günceller. Yalnızca "filtrelenmemiş HTML" yetkisi olanlar (yöneticiler ve editörler) yükleyebilir. Bu sayfalarda temanın üst/alt bilgisi görünmez; istatistik gibi eklenti kodları çalışır.

## Kullanım

1. **Almanaklar → Yeni Almanak**: bölüm iskeleti hazır gelir.
2. Kenar çubuğundaki **Almanak künyesi**nden yıl, inceleme dönemi ve yayıncıyı girin; **Özet** başlığın altında görünür.
3. Görseller için WordPress'in **Görsel** bloğunu (büyütme: "Tıklayınca büyüt"), alıntılar için **Alıntı**, dipnotlar için editörün **Dipnot** özelliğini kullanın.
4. Dizin `/almanaklar/` adresindedir. **Ayarlar → Okuma** altından almanaklar ana sayfa ve RSS akışına da alınabilir.

Eklenti silindiğinde almanaklar veritabanında kalır.

## Sırada

Grafik bloğu, arşiv bloğu, kronoloji ve arşiv filtreleri; ardından mevcut HTML almanakların içe aktarılması.

## Geliştirme

```sh
sh tests/run.sh
php tools/extract-strings.php && python3 tools/build-catalog.py   # İngilizcesi: tools/en_US.py
```

Sürüm: sürümü yükseltin, CHANGELOG'a yazın, `git tag vX.Y.Z && git push origin vX.Y.Z`.

Yazı tipleri (Newsreader, Inter, IBM Plex Mono) SIL OFL 1.1 lisanslıdır. Eklenti GPL-3.0-or-later.
