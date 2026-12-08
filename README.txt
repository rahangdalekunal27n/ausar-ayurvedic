AUSAR PLUS WEBSITE - HOW TO PUT IT ONLINE

1. Upload everything in this folder to your hosting's public_html folder
   (keep the folders: assets, data, uploads). Hosting must support PHP 7.4 or newer.
   Most shared hosting (Hostinger, GoDaddy, Bluehost, cPanel) does.
2. Make sure the folders "data" and "uploads" are writable (permission 755, or 775 if saving fails).
3. Open yourdomain.com/admin.html
   Default password: ausar@2026
   Change it straight away: Admin > Shop details > Change password.
4. In the admin panel the client can:
   - Daily offer: turn the pop-up on/off and change its text
   - Products: add, delete, hide, reorder, change price/MRP/size/category and photo
   - Team: add or delete members, change name/role/city, upload photos, reorder
   - Shop details: WhatsApp number, phone, hours, founder photo, password
   Press "Save changes" and the website updates for everyone.
5. Orders: every Order button opens WhatsApp with the product name filled in.

Keep a backup of the "data" and "uploads" folders. They hold all edits and photos.
Nginx servers: also block public access to /data/ (Apache is handled by .htaccess).
Use HTTPS (free SSL in your hosting panel) so the admin login is encrypted.
