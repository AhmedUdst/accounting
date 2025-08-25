<!-- Partial View: resources/views/accounts/partials/account_tree.blade.php -->
@php
    $indent = $level ?? 0;
@endphp

<tr>
    <td style="padding-left: {{ 12 * $indent }}px;">
        {{ $account->code }}
    </td>
    <td>
        {{ $account->name }}
        @if(!$account->active)
            <span class="badge bg-secondary ms-2">Inactive</span>
        @else
            <span class="badge bg-success ms-2">Active</span>
        @endif
    </td>
    <td>{{ $account->type }}</td>
    <td class="text-end">
        <a href="{{ route('accounts.edit', $account->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
        <form action="{{ route('accounts.destroy', $account->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this account?');">Delete</button>
        </form>
    </td>
</tr>

@if ($account->children && $account->children->isNotEmpty())
    @foreach ($account->children as $child)
        @include('accounts.partials.account_tree', ['account' => $child, 'level' => ($level ?? 0) + 1])
    @endforeach
@endif
