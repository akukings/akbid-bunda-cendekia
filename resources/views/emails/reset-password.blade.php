<x-mail::message>
# Atur Ulang Kata Sandi

Halo, **{{ $name }}**!

Kami menerima permintaan untuk mengatur ulang kata sandi akun panel admin Anda di Portal Akademi Kebidanan Bunda Cendekia.

<x-mail::button :url="$url">
Atur Ulang Kata Sandi
</x-mail::button>

Tautan ini berlaku selama **{{ $expire }} menit**. Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan email ini dan kata sandi Anda tetap aman.

Jika tombol di atas tidak berfungsi, salin dan tempel tautan berikut ke browser Anda:
<span class="break-all">{{ $url }}</span>

Salam hangat,<br>
Akademi Kebidanan Bunda Cendekia
</x-mail::message>
