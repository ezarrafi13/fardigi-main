@extends('layouts.app')

@section('title', 'Invoice ' . $code . ' - RoboCore')

@section('extra-css')
<style media="print">
    body { background: #fff; }
    .no-print { display: none !important; }
    .print-only { display: block !important; }
    .invoice-container { border: none !important; box-shadow: none !important; margin: 0 !important; padding: 0 !important; }
</style>
<style>
    .invoice-container { max-width: 800px; margin: 2rem auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
    .inv-header { background: #0b1f3a; color: #fff; padding: 32px 40px; display: flex; justify-content: space-between; align-items: center; }
    .inv-body { padding: 40px; }
</style>
@endsection

@section('content')

@if(isset($error))
    <div class="max-w-md mx-auto mt-20 p-6 bg-red-50 border border-red-200 rounded-3xl text-center">
        <h2 class="text-red-600 font-black text-xl mb-2">Error</h2>
        <p class="text-sm text-red-800">{{ $error }}</p>
        <a href="{{ route('catalog.index') }}" class="mt-4 inline-block bg-white border border-red-200 text-red-700 px-4 py-2 rounded-xl text-xs font-bold hover:bg-red-50 transition">Kembali ke Katalog</a>
    </div>
@else
    <!-- Top Bar (No Print) -->
    <div class="no-print bg-white border-b border-slate-200 p-4 sticky top-0 z-50 shadow-sm">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-slate-500 hover:text-brand flex items-center gap-1">
                &larr; Kembali ke Katalog
            </a>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2 transition shadow-md">
                    🖨️ Cetak Invoice
                </button>
            </div>
        </div>
    </div>

    <div class="invoice-container">
        <div class="inv-header">
            <div>
                <h1 class="text-3xl font-black tracking-tight" style="font-family:'Garet',sans-serif;">RoboCore</h1>
                <p class="text-xs text-slate-400 mt-1">Invoice Pengambilan Barang</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">KODE INVOICE</p>
                <p class="text-xl font-mono font-bold text-white">{{ $order->invoice_code }}</p>
            </div>
        </div>

        <div class="inv-body">
            <div class="flex flex-col md:flex-row justify-between gap-8 mb-10 pb-8 border-b border-slate-200">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2">Informasi Pemesan</p>
                    <h3 class="text-lg font-black text-slate-900">{{ $order->customer_name }}</h3>
                    <p class="text-sm text-slate-600 mt-1">📞 {{ $order->customer_phone }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div class="flex items-center gap-6 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                    <div class="w-24 h-24 bg-white p-1 rounded-xl shadow-sm border border-slate-100 flex-shrink-0">
                        <img src="{{ $qrApiUrl }}" alt="QR Code" class="w-full h-full object-cover">
                    </div>
                    <div class="text-sm">
                        <p class="font-bold text-slate-900 mb-1">Tunjukkan QR ini!</p>
                        <p class="text-xs text-slate-500 leading-relaxed">Tunjukkan QR code ini ke admin RoboCore di counter untuk memverifikasi dan mengambil barang Anda.</p>
                    </div>
                </div>
            </div>

            <table class="w-full mb-8">
                <thead>
                    <tr class="border-b-2 border-slate-800 text-left">
                        <th class="py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider w-12">No</th>
                        <th class="py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Komponen</th>
                        <th class="py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-right">Harga</th>
                        <th class="py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-center w-20">Qty</th>
                        <th class="py-3 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $i => $item)
                        <tr class="border-b border-slate-100">
                            <td class="py-4 text-xs font-mono text-slate-500">{{ $i+1 }}</td>
                            <td class="py-4">
                                <div class="font-bold text-sm text-slate-900">{{ $item->product->name ?? 'Produk Dihapus' }}</div>
                                <div class="text-[10px] font-mono text-brand mt-0.5">{{ $item->product->sku ?? '-' }}</div>
                            </td>
                            <td class="py-4 text-right text-xs font-mono">Rp {{ number_format($item->price,0,',','.') }}</td>
                            <td class="py-4 text-center text-xs font-bold">{{ $item->qty }}</td>
                            <td class="py-4 text-right text-sm font-bold text-slate-900">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end mb-8">
                <div class="w-72 bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <div class="flex justify-between items-center mb-3 pb-3 border-b border-slate-200">
                        <span class="text-xs font-bold text-slate-500">Status Pembayaran</span>
                        @if($order->status === 'COMPLETED')
                            <span class="text-[10px] font-black bg-emerald-100 text-emerald-700 px-2 py-1 rounded">LUNAS</span>
                        @elseif($order->status === 'CANCELLED')
                            <span class="text-[10px] font-black bg-red-100 text-red-700 px-2 py-1 rounded">BATAL</span>
                        @else
                            <span class="text-[10px] font-black bg-amber-100 text-amber-700 px-2 py-1 rounded">BELUM BAYAR</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-end">
                        <span class="text-sm font-black text-slate-900">TOTAL</span>
                        <span class="text-2xl font-black text-brand tracking-tight" style="font-family:'Garet',sans-serif;">Rp {{ number_format($order->total_price,0,',','.') }}</span>
                    </div>
                </div>
            </div>

            <div class="text-center text-[10px] text-slate-400 font-medium">
                Terima kasih telah berbelanja di RoboCore.<br>Barang yang sudah dibeli dapat ditukar jika terdapat cacat pabrik dalam waktu 1x24 jam.
            </div>
        </div>
    </div>
@endif

@endsection
