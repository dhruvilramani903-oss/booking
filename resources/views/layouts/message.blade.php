<style>
    .error { color: red; margin-bottom: 10px; }
    .success { color: green; margin-bottom: 10px; }
</style>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="error">
        <ul>
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
