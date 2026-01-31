@extends('layouts.template')
@section('content')
<div class="container py-4">
  <h3 class="mb-4">Checkout</h3>
  <div class="row">
    <div class="col col-8">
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
      <div class="row mb-2">
        <div class="col col-12 mb-4">
          <div class="card card-modern">
            <div class="card-header font-weight-bold">
              Item Pesanan
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Produk</th>
                      <th>Harga</th>
                      <th>Diskon</th>
                      <th>Qty</th>
                      <th>Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($itemcart->detail as $detail)
                    <tr>
                      <td>{{ $no++ }}</td>
                      <td>
                        {{ $detail->produk->nama_produk }}
                        <br />
                        <small class="text-muted">{{ $detail->produk->kode_produk }}</small>
                      </td>
                      <td>Rp. {{ number_format($detail->harga, 0, ',', '.') }}</td>
                      <td>Rp. {{ number_format($detail->diskon, 0, ',', '.') }}</td>
                      <td>{{ number_format($detail->qty, 0) }}</td>
                      <td>Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col col-12">
          <div class="card card-modern">
            <div class="card-header font-weight-bold">Alamat Pengiriman</div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr>
                      <th>Nama Penerima</th>
                      <th>Alamat</th>
                      <th>No Telp</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                  @if($itemalamatpengiriman)
                    <tr>
                      <td>{{ $itemalamatpengiriman->nama_penerima }}</td>
                      <td>
                        {{ $itemalamatpengiriman->alamat }}<br />
                        {{ $itemalamatpengiriman->kelurahan}}, {{ $itemalamatpengiriman->kecamatan}}<br />
                        {{ $itemalamatpengiriman->kota}}, {{ $itemalamatpengiriman->provinsi}} - {{ $itemalamatpengiriman->kodepos}}
                      </td>
                      <td>{{ $itemalamatpengiriman->no_tlp }}</td>
                      <td>
                        <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-success btn-sm">
                          Ubah Alamat
                        </a>                        
                      </td>
                    </tr>
                  @else
                    <tr>
                      <td colspan="4" class="text-center text-muted">
                        Belum ada alamat pengiriman. <a href="{{ route('alamatpengiriman.index') }}">Tambah alamat</a>
                      </td>
                    </tr>
                  @endif
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card-footer">
              <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-sm btn-primary">
                Tambah Alamat
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col col-4">
      <div class="card card-modern">
        <div class="card-header font-weight-bold">
          Ringkasan Pesanan
        </div>
        <div class="card-body">
          <table class="table">
            <tr>
              <td>No Invoice</td>
              <td class="text-right font-weight-bold">
                {{ $itemcart->no_invoice }}
              </td>
            </tr>
            <tr>
              <td>Subtotal</td>
              <td class="text-right">
                Rp. {{ number_format($itemcart->subtotal, 0, ',', '.') }}
              </td>
            </tr>
            <tr>
              <td>Diskon</td>
              <td class="text-right">
                Rp. {{ number_format($itemcart->diskon, 0, ',', '.') }}
              </td>
            </tr>
            <tr>
              <td><strong>Total</strong></td>
              <td class="text-right font-weight-bold text-primary">
                Rp. {{ number_format($itemcart->total, 0, ',', '.') }}
              </td>
            </tr>
          </table>
        </div>
        <div class="card-footer">
          <form action="{{ route('transaksi.store') }}" method="post">
            @csrf()
            <button type="submit" class="btn btn-danger btn-block btn-lg">
              <i class="fa fa-shopping-bag"></i> Buat Pesanan
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
  .card-modern {
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 14px 40px rgba(15, 76, 129, .10);
  }
</style>
@endpush
@endsection
