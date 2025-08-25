<li class="list-group-item" style="padding-left: {{ $level * 20 }}px;">
    {{ $account->name }}: 
    <span class="float-end">
        {{ number_format($account->journalEntries->sum('debit') - $account->journalEntries->sum('credit'), 2) }}
    </span>

    @if ($account->children->isNotEmpty())
        <ul class="list-group mt-2">
            @foreach ($account->children as $child)
                @include('reports.partials.balance_tree', ['account' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li>
