@extends('layouts.user')

@section('title', 'Pembayaran Denda - Perpustakaan Digital')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4 py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-qrcode me-2"></i>Pembayaran Denda
                    </h4>
                </div>
                <div class="card-body p-4">

                    <div class="bg-light rounded-4 p-4 mb-4 text-center">
                        <h5 class="text-muted mb-2">Total Yang Harus Dibayar</h5>
                        <h2 class="fw-bold text-success mb-0">
                            Rp {{ number_format($pengembalian->total_denda, 0, ',', '.') }}
                        </h2>
                        <small class="text-muted">Kode: {{ $pengembalian->peminjaman->kode_peminjaman }}</small>
                    </div>

                    <div class="alert alert-info rounded-3 mb-4">
                        <div class="d-flex gap-3 align-items-center">
                            <i class="fas fa-info-circle fs-3"></i>
                            <div>
                                <strong class="d-block">Metode Pembayaran QRIS</strong>
                                <small>Silakan klik tombol di bawah untuk melakukan pembayaran melalui Midtrans.</small>
                            </div>
                        </div>
                    </div>

                    <button id="payButton" class="btn btn-success w-100 py-3 rounded-pill fw-semibold">
                        <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                    </button>

                    <div class="text-center mt-4">
                        <a href="/profile" class="text-muted text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $('#payButton').click(function() {
        Swal.fire({
            title: 'Memproses Pembayaran...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Step 1: Create transaction
        $.ajax({
            url: '/payment/create/' + {{ $pengembalian->id }},
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.close();

                if (response.success) {
                    // Step 2: Open Snap payment popup
                    snap.pay(response.snap_token, {
                        onSuccess: function(result) {
                            console.log('Payment success:', result);

                            // Step 3: Update status via manual success endpoint
                            $.ajax({
                                url: '/api/payment/success/' + {{ $pengembalian->id }},
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                    'Accept': 'application/json'
                                },
                                data: {
                                    order_id: result.order_id,
                                    transaction_id: result.transaction_id
                                },
                                success: function(res) {
                                    console.log('Update success:', res);
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Pembayaran Berhasil!',
                                        text: 'Terima kasih, pembayaran denda Anda telah berhasil diproses',
                                        confirmButtonColor: '#198754'
                                    }).then(() => {
                                        window.location.href = '/profile';
                                    });
                                },
                                error: function(xhr, status, error) {
                                    console.error('Update failed:', xhr.responseText);
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Pembayaran Berhasil',
                                        text: 'Status akan segera diperbarui. Silakan refresh halaman.',
                                        confirmButtonColor: '#198754'
                                    }).then(() => {
                                        window.location.href = '/profile';
                                    });
                                }
                            });
                        },
                        onPending: function(result) {
                            console.log('Payment pending:', result);
                            Swal.fire({
                                icon: 'info',
                                title: 'Menunggu Pembayaran',
                                text: 'Silakan selesaikan pembayaran Anda',
                                confirmButtonColor: '#198754'
                            });
                        },
                        onError: function(result) {
                            console.error('Payment error:', result);
                            Swal.fire({
                                icon: 'error',
                                title: 'Pembayaran Gagal',
                                text: 'Silakan coba lagi',
                                confirmButtonColor: '#198754'
                            });
                        },
                        onClose: function() {
                            console.log('Payment popup closed');
                            Swal.fire({
                                icon: 'warning',
                                title: 'Pembayaran Dibatalkan',
                                text: 'Anda belum menyelesaikan pembayaran',
                                confirmButtonColor: '#198754'
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.error || 'Gagal membuat transaksi'
                    });
                }
            },
            error: function(xhr) {
                Swal.close();
                console.error('AJAX error:', xhr);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan, silakan coba lagi'
                });
            }
        });
    });
});
</script>
@endsection