@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">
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
  <div class="row">
    <div class="col col-lg-8 col-md-8 mb-2">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Item</h3>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>
                    No
                  </th>
                  <th>
                    Kode
                  </th>
                  <th>
                    Nama
                  </th>
                  <th>
                    Harga
                  </th>
                  <th>
                    Qty
                  </th>
                  <th>
                    Subtotal
                  </th>
                </tr>
              </thead>
              <tbody>
                @php $totalItem = 0; @endphp
                @foreach($itemorder->cart->detail as $detail)
                <tr>
                  <td>{{ $no++ }}</td>
                  <td>{{ $detail->produk->kode ?? '-' }}</td>
                  <td>{{ $detail->produk->nama ?? '-' }}</td>
                  <td class="text-right">{{ number_format($detail->harga, 0, ',', '.') }}</td>
                  <td class="text-right">{{ $detail->qty }}</td>
                  <td class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @php $totalItem += $detail->subtotal; @endphp
                @endforeach
                <tr>
                  <td colspan="5">
                    <b>Total</b>
                  </td>
                  <td class="text-right">
                    <b>{{ number_format($totalItem, 0, ',', '.') }}</b>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer">
          <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-danger">Tutup</a>
        </div>
      </div>
    </div>
    <div class="col col-lg-4 col-md-4">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Ringkasan</h3>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <form action="{{ route('transaksi.update', $itemorder->id) }}" method="POST">
              @csrf
              @method('PUT')
              <table class="table">
                <tbody>
                  <tr>
                    <td>
                      Total
                    </td>
                    <td>
                      <input type="text" name="total" id="total" class="form-control" value="{{ $itemorder->cart->total }}">
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Subtotal
                    </td>
                    <td>
                    <input type="text" name="subtotal" id="subtotal" class="form-control" value="{{ $itemorder->cart->subtotal }}">
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Diskon
                    </td>
                    <td>
                      <input type="text" name="diskon" id="diskon" class="form-control" value="{{ $itemorder->cart->diskon }}">
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Ongkir
                    </td>
                    <td>
                      <input type="text" name="ongkir" id="ongkir" class="form-control" value="{{ $itemorder->cart->ongkir }}">
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Ekspedisi
                    </td>
                    <td>
                      <input type="text" name="ekspedisi" id="ekspedisi" class="form-control" value="{{ $itemorder->cart->ekspedisi }}">
                    </td>
                  </tr>
                  <tr>
                    <td>
                      No. Resi
                    </td>
                    <td>
                      <input type="text" name="no_resi" id="no_resi" class="form-control" value="{{ $itemorder->cart->no_resi }}">
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Status Pembayaran
                    </td>
                    <td>
                      <select name="status_pembayaran" id="status_pembayaran" class="form-control">
                        <option value="belum" {{ $itemorder->cart->status_pembayaran == 'belum' ? 'selected' : '' }}>Belum Dibayar</option>
                        <option value="lunas" {{ $itemorder->cart->status_pembayaran == 'lunas' ? 'selected' : '' }}>Sudah Dibayar</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Status Pengiriman
                    </td>
                    <td>
                      <select name="status_pengiriman" id="status_pengiriman" class="form-control">
                        <option value="belum" {{ $itemorder->cart->status_pengiriman == 'belum' ? 'selected' : '' }}>Belum</option>
                        <option value="diproses" {{ $itemorder->cart->status_pengiriman == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="dikirim" {{ $itemorder->cart->status_pengiriman == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="selesai" {{ $itemorder->cart->status_pengiriman == 'selesai' ? 'selected' : '' }}>Selesai</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>
                    </td>
                    <td>
                      <button type="submit" class="btn btn-primary">Update</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection