@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-3xl px-4 pb-20 pt-12">
    <h1 class="text-3xl font-bold text-white">Thanh toan don hang</h1>

    @if (session('success'))
        <div class="mt-4 rounded-xl border border-emerald-400/50 bg-emerald-500/10 p-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    <div class="mt-8 rounded-3xl border border-white/10 bg-slate-900/80 p-6">
        <div class="grid gap-3 text-sm text-slate-300 md:grid-cols-2">
            <p>Ma don: <span class="font-semibold text-white">{{ $order->order_code }}</span></p>
            <p>Trang thai: <span class="font-semibold {{ $order->status === 'paid' ? 'text-emerald-300' : 'text-amber-300' }}">{{ strtoupper($order->status) }}</span></p>
            <p>Goi: <span class="font-semibold text-white">{{ $order->plan->name }}</span></p>
            <p>So tien: <span class="font-semibold text-white">{{ number_format($order->amount, 0, ',', '.') }}đ</span></p>
        </div>

        <div class="mt-6 rounded-2xl border border-cyan-300/30 bg-cyan-300/10 p-5">
            <p class="text-xs uppercase tracking-widest text-cyan-200">Chuyen khoan ngan hang</p>
            <p class="mt-3 text-sm text-slate-200">Ngan hang: MB Bank</p>
            <p class="mt-1 text-sm text-slate-200">So tai khoan: 0123456789</p>
            <p class="mt-1 text-sm text-slate-200">Chu tai khoan: PROMPTNHANH TECHNOLOGY</p>
            <p class="mt-3 text-sm text-slate-200">Noi dung chuyen khoan:</p>
            <p class="mt-1 rounded-lg bg-slate-950/70 px-3 py-2 text-base font-semibold tracking-wide text-cyan-200">{{ $order->transfer_content }}</p>
        </div>

        <p class="mt-4 text-xs text-slate-400">Sau khi he thong nhan duoc giao dich hop le, goi se duoc kich hoat tu dong. Ban cung se nhan thong bao trong dashboard va email xac nhan.</p>

        @if (auth()->user()?->role === 'admin' && $order->status !== 'paid')
            <form method="POST" action="{{ route('orders.manual-approve', $order->order_code) }}" class="mt-6 flex gap-3">
                @csrf
                <input name="transaction_id" type="text" placeholder="Ma giao dich (optional)" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm" />
                <button type="submit" class="rounded-xl bg-emerald-300 px-4 py-2 text-sm font-semibold text-slate-900">Duyet tay</button>
            </form>
        @endif
    </div>
</section>
@endsection
