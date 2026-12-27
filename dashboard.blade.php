@extends('layout')

@section('content')
<form method="get" class="card">
    Month <input type="month" name="month" value="{{ $month }}"> <button>View</button>
</form>

<div class="cards">
    <div class="card">Income<b>₹{{ number_format($totals['income']) }}</b></div>
    <div class="card">Spending (needs + wants)<b>₹{{ number_format($totals['spending']) }}</b></div>
    <div class="card">Invested / saved<b>₹{{ number_format($totals['invested_or_saved']) }}</b></div>
    <div class="card">Savings rate<b>{{ $totals['savings_rate'] }}%</b></div>
</div>

<div class="card">
    <h3>Budget vs actual</h3>
    <table>
        <tr><th>Category</th><th>Bucket</th><th class="num">Budget</th><th class="num">Actual</th><th class="num">Left</th><th>Used</th></tr>
        @foreach ($rows as $r)
            @php $over = $r['variance'] < 0 && $r['bucket'] !== 'saving'; @endphp
            <tr>
                <td>{{ $r['category'] }}</td><td>{{ $r['bucket'] }}</td>
                <td class="num">₹{{ number_format($r['budget']) }}</td>
                <td class="num">₹{{ number_format($r['actual']) }}</td>
                <td class="num {{ $over ? 'over' : '' }}">{{ number_format($r['variance']) }}</td>
                <td><div class="bar"><span class="{{ $over ? 'over' : '' }}" style="width:{{ min($r['used_pct'] ?? 0, 100) }}%"></span></div></td>
            </tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h3>Insights</h3>
    <ul>@foreach ($insights as $line)<li>{{ $line }}</li>@endforeach</ul>
</div>

<div class="card">
    <h3>Monthly trend</h3>
    <table>
        <tr><th>Month</th><th class="num">Income</th><th class="num">Spending</th><th class="num">Savings rate</th></tr>
        @foreach ($trend as $t)
            <tr><td>{{ $t['month'] }}</td><td class="num">₹{{ number_format($t['income']) }}</td><td class="num">₹{{ number_format($t['spending']) }}</td><td class="num">{{ $t['savings_rate'] }}%</td></tr>
        @endforeach
    </table>
</div>

<form method="post" action="{{ route('budgets.save') }}" class="card">
    @csrf
    <h3>Set a budget for {{ $month }}</h3>
    <input type="hidden" name="month" value="{{ $month }}">
    <select name="category_id">@foreach ($rows as $r)<option value="{{ $r['category_id'] }}">{{ $r['category'] }}</option>@endforeach</select>
    <input type="number" name="amount" min="0" step="0.01" placeholder="Amount" required>
    <button>Save</button>
</form>
@endsection
