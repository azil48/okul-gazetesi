# Okul Gazetesi Veri Tabanı Sistemi

Giresun Mesleki ve Teknik Anadolu Lisesi için tek dosyalı PHP + SQLite haber arşivi.

- `index.php`: tüm uygulama
- `.cpanel.yml`: cPanel "Git Version Control" ile `public_html/` içine otomatik kopyalama
- Veriler (veri tabanı, yüklenen dosyalar) depoda yoktur; sunucuda `gazete_data` klasöründe durur.

Otomatik dağıtım: cPanel cron her 5 dakikada GitHub'dan çeker ve index.php'yi yayına alır.
