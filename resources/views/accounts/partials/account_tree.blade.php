<!-- Partial View: resources/views/accounts/partials/account_table_row.blade.php -->
<tr>
    <td style="padding-left: calc(15px * {{ $level }});">
        @if ($account->children->isNotEmpty())
            <strong>{{ $account->name }}</strong>
        @else
           {{ $account->code }} {{ $account->name }}
        @endif
        
    </td>
    <td class="text-center">
        <a href="{{ route('accounts.edit', $account->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('accounts.destroy', $account->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</button>
        </form>
    </td>
</tr>
@if ($account->children->isNotEmpty())
    @foreach ($account->children as $child)
        @include('accounts.partials.account_tree', ['account' => $child, 'level' => $level + 1])
    @endforeach
@endif
