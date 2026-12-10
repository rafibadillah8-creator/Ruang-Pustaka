# 📚 Ruang Pustaka

Aplikasi perpustakaan digital dan peminjaman/pembelian akses buku berbasis **Laravel** yang terintegrasi dengan payment gateway **Midtrans**.

## 🖼️ Tampilan Aplikasi (Preview)

### 1. Halaman Utama
![Tampilan Halaman Utama](preview-utama.png)

### 2. Katalog & Detail Buku
![Tampilan Katalog Buku](preview-katalog.png)

### 3. Halaman Pembayaran
![Tampilan Pembayaran](preview-pembayaran.png)

---

## ✨ Fitur Utama
- **Katalog Buku Digital:** Pencarian dan penjelajahan koleksi buku.
- **Sistem Moderasi & Manajemen:** Pengelolaan data buku dan pengguna.
- **Pembayaran Otomatis (Midtrans):** Verifikasi transaksi *real-time* sebelum membuka akses buku.

---

## 💳 Midtrans Payment Setup

For sandbox payments, set `MIDTRANS_IS_PRODUCTION=false` and use both the client key and server key from the same Midtrans sandbox account. Midtrans sandbox dashboard keys may use the `Mid-client-` and `Mid-server-` prefixes; the key prefix alone does not determine whether the API is sandbox or production. The mode setting selects the API environment. After changing values in `.env`, run:

```bash
php artisan config:clear
```

- **Akses Buku:** Book access is granted only after the server verifies a successful Midtrans transaction (`settlement`, or an accepted `capture`). A browser success callback by itself does not grant access.
- **Webhook Endpoint:** Configure the Midtrans Payment Notification URL to the public `/api/midtrans/notification` endpoint. Notifications are accepted only when their signature and gross amount match the configured server key and local payment order.

### Pengujian Lokal (Laragon & Ngrok)
For local Laragon development, a `.test` URL is not reachable by Midtrans, so notifications cannot be delivered directly to the local machine. Payment status can still be checked through Midtrans's Status API; if it returns `Transaction doesn't exist`, verify that the Client Key and Server Key are from the same Sandbox merchant account as the transaction, keep `MIDTRANS_IS_PRODUCTION=false`, and run `php artisan config:clear`.

To test notifications locally, expose the application through a secure public tunnel and configure the tunnel URL with `/api/midtrans/notification` in the Sandbox dashboard. Never use Sandbox keys in Production or commit keys to source control.

When using ngrok for local notifications, set the Midtrans Sandbox Payment Notification URL to the active HTTPS ngrok URL followed by `/api/midtrans/notification`. Keep using the Laragon `.test` host in the browser. The application restricts ngrok-host requests to this notification endpoint; all other routes remain local. A free ngrok URL can change after restarting the tunnel, so update the Sandbox dashboard URL when it changes.
I couldnt make all of this without claude help ❤️
