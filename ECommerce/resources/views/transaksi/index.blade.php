@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            Data Transaksi
          </h3>
          @if($itemuser->role != 'admin')
          <span class="badge badge-info float-right">Mode: Customer</span>
          @else
          <span class="badge badge-success float-right">Mode: Admin</span>
          @endif
        </div>
        <div class="card-body">
          <!-- digunakan untuk menampilkan pesan error atau sukses -->
          @if(count($errors) > 0)
          @foreach($errors->all() as $error)
              <div class="alert alert-warning">{{ $error }}</div>
          @endforeach
          @endif
          @if ($message = Session::get('error'))
              <div class="alert alert-warning">
                  <p>{{ $message }}</p>
              </div>
          @endif
          @if ($message = Session::get('success'))
              <div class="alert alert-success">
                  <p>{{ $message }}</p>
              </div>
          @endif
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Invoice</th>
                  <th>Nama Penerima</th>
                  <th>Sub Total</th>
                  <th>Diskon</th>
                  <th>Ongkir</th>
                  <th>Total</th>
                  <th>Status Pembayaran</th>
                  <th>Status Pengiriman</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
              @forelse($itemorder as $order)
                <tr>
                  <td>
                    {{ ++$no }}
                  </td>
                  <td>
                    {{ $order->cart->no_invoice }}
                  </td>
                  <td>
                    {{ $order->nama_penerima }}
                  </td>
                  <td>
                    {{ number_format($order->cart->subtotal, 2) }}
                  </td>
                  <td>
                    {{ number_format($order->cart->diskon, 2) }}
                  </td>
                  <td>
                    {{ number_format($order->cart->ongkir, 2) }}
                  </td>
                  <td>
                    {{ number_format($order->cart->total, 2) }}
                  </td>                  
                  <td>
                    @if($order->cart->status_pembayaran == 'lunas')
                    <span class="badge badge-success">Lunas</span>
                    @else
                    <span class="badge badge-warning">{{ $order->cart->status_pembayaran }}</span>
                    @endif
                  </td>
                  <td>
                    @if($order->cart->status_pengiriman == 'dikirim')
                    <span class="badge badge-success">Dikirim</span>
                    @elseif($order->cart->status_pengiriman == 'selesai')
                    <span class="badge badge-success">Selesai</span>
                    @else
                    <span class="badge badge-secondary">{{ $order->cart->status_pengiriman }}</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('transaksi.show', $order->id) }}" class="btn btn-sm btn-info mb-2">
                      Detail
                    </a>
                    @if($itemuser->role == 'admin')
                    <a href="{{ route('transaksi.edit', $order->id) }}" class="btn btn-sm btn-primary mb-2">
                      Edit
                    </a>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="10" class="text-center text-muted">Belum ada transaksi</td>
                </tr>
              @endforelse
              </tbody>
            </table>
          </div>
          {{ $itemorder->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection