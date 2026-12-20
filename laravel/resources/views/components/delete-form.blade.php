@props(['action'])

<form method="POST" action="{{ $action }}" class="inline">
    @csrf
    @method('DELETE')

    <button type="submit" class="text-red-600 hover:underline">
        Delete
    </button>
</form>