@extends('layout')

@section('content')
<form method="post" action="{{ route('transactions.store') }}" class="card">
    @csrf
    <h3>Add transaction</h3>
    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
    <select name="category_id">@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
    <input name="description" placeholder="Description" value="{{ old('description') }}" required>
    <input type="number" name="amount" min="0.01" step="0.01" placeholder="Amount" required>
    <select name="payment_method"><option>UPI</option><option>Card</option><option>Cash</option><option>Bank transfer</option></select>
    <button>Add</button>
</form>

<div class="card">
    <table>
        <tr><th>Date</th><th>Category</th><th>Description</th><th>Paid by</th><th class="num">Amount</th><th></th></tr>
        @foreach ($transactions as $t)
            <tr>
                <td>{{ $t->date->format('d M Y') }}</td><td>{{ $t->category->name }}</td>
                <td>{{ $t->description }}</td><td>{{ $t->payment_method }}</td>
                <td class="num">₹{{ number_format($t->amount) }}</td>
                <td>
                    <form method="post" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Delete this transaction?')">
                        @csrf @method('DELETE')<button>Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <p>
        @if ($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">Newer</a>@endif
        Page {{ $transactions->currentPage() }} of {{ $transactions->lastPage() }}
        @if ($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Older</a>@endif
    </p>
</div>
@endsection
