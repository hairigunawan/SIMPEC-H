# Diagram Status Transaksi Penyewaan

Tabel `transaksi_penyewaan` memiliki tiga kolom status yang mengukur hal berbeda dan tidak boleh dianggap saling menggantikan:

| Kolom | Domain | Sumber perubahan |
|---|---|---|
| `status` | `active`, `completed` | `AdminRentalController@store` dan `SupervisorHarvestController@complete` membuat `active`; `SupervisorRentalController@complete` mengubah ke `completed`. |
| `status_pembayaran` | `unpaid`, `paid`, `failed`, `expired` | Pembuatan transaksi selalu `unpaid`; `SupervisorPaymentController@markPaid` mengubah `unpaid` menjadi `paid`; `MidtransWebhookController@receive` mengubah sesuai hasil pemetaan Midtrans. |
| `midtrans_status` | string mentah dari Midtrans, misalnya `pending`, `capture`, `settlement`, `deny`, `cancel`, `expire`, `failure` | `FarmerPaymentController@store` mengisi `pending` saat membuat transaksi Snap; webhook menyimpan `transaction_status` terakhir. |

## 1. Siklus hidup penyewaan (`status`)

```mermaid
stateDiagram-v2
    [*] --> active: dibuat manual oleh Admin atau panen diselesaikan Pengawas
    active --> completed: Selesaikan Penyewaan oleh Pengawas pemilik, syarat status_pembayaran = paid
    completed --> [*]: terminal
```

Aturan:

- `status` tidak berubah otomatis saat pembayaran lunas. Pembayaran hanya mengubah `status_pembayaran`.
- `completed` hanya dapat dicapai dari `active`, hanya oleh `pengawas_id` pemilik transaksi, dan hanya jika `status_pembayaran = paid`.
- Setelah `completed`, transaksi tidak dapat diselesaikan ulang atau dikembalikan ke `active`.
- `selesai_pada` dan `bukti_foto` (opsional) diisi bersamaan dengan perpindahan ke `completed`.

## 2. Status pembayaran (`status_pembayaran`)

```mermaid
stateDiagram-v2
    [*] --> unpaid: transaksi penyewaan dibuat
    unpaid --> paid: Pengawas menandai lunas manual
    unpaid --> paid: webhook settlement atau capture dengan fraud selain challenge/deny
    unpaid --> failed: webhook deny, cancel, failure, atau capture dengan fraud deny
    unpaid --> expired: webhook expire
    failed --> paid: webhook settlement atau capture dengan fraud selain challenge/deny
    expired --> paid: webhook settlement atau capture dengan fraud selain challenge/deny
    failed --> expired: notifikasi gateway berikutnya
    expired --> failed: notifikasi gateway berikutnya
    paid --> paid: notifikasi berikutnya diabaikan untuk status pembayaran
```

Aturan:

- `paid` bersifat terminal untuk `status_pembayaran`; webhook `expire`, `deny`, atau `failure` yang datang setelahnya tidak menurunkan status.
- `FarmerPaymentController@store` tidak pernah menetapkan `paid`; ia hanya menyimpan data transaksi Snap dan `midtrans_status = pending`. Status lunas non-tunai hanya berasal dari webhook bertanda tangan valid dan nominal cocok.
- Verifikasi manual `SupervisorPaymentController@markPaid` hanya berlaku saat status masih `unpaid`; ia mengisi `dibayar_oleh` dan `dibayar_pada`.
- Webhook yang menetapkan `paid` mengisi `dibayar_pada` bila masih kosong, tetapi tidak mengisi `dibayar_oleh` karena bukan verifikasi manual pengawas.
- `failed` dan `expired` bukan status terminal karena notifikasi gateway yang lebih baru masih dapat memetakan ke `paid`.

## 3. Status mentah Midtrans (`midtrans_status`)

`midtrans_status` bukan state machine internal, melainkan cerminan nilai `transaction_status` terakhir dari Midtrans. Kolom ini berguna untuk audit dan dapat berubah walaupun `status_pembayaran` sudah `paid`.

```mermaid
flowchart LR
    A[Snap dibuat] --> B[midtrans_status = pending, status_pembayaran tetap unpaid]
    W[Webhook valid] --> T{transaction_status}
    T -->|settlement| P[status_pembayaran = paid]
    T -->|capture + fraud selain challenge/deny| P
    T -->|capture + fraud deny| F[status_pembayaran = failed]
    T -->|capture + fraud challenge| N[tidak mengubah status_pembayaran]
    T -->|deny / cancel / failure| F
    T -->|expire| E[status_pembayaran = expired]
    T -->|pending / nilai lain| N
    P --> S[midtrans_status tetap menyimpan nilai mentah terbaru]
```

Aturan:

- `midtrans_status` disimpan apa adanya dari payload webhook, termasuk saat status pembayaran tidak berubah.
- `midtrans_order_id` unik per transaksi; webhook mencocokkan `gross_amount` dengan `total_biaya` sebelum memproses dan memakai `lockForUpdate`.
- Notifikasi berulang bersifat idempoten: `dibayar_pada` yang sudah terisi tidak ditimpa, dan `status_pembayaran = paid` tidak diturunkan.
- Jika `midtrans_status` dan `status_pembayaran` tampak berbeda, `status_pembayaran` adalah sumber kebenaran untuk tagihan; `midtrans_status` hanya menyimpan status mentah gateway.
