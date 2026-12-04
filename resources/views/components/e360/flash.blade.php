@if(session('success'))
    <div class="x-flash" role="status"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M7.5 12.5l3 3 6-6.5"/></svg><p>{{ session('success') }}</p></div>
@endif
@if($errors->any())
    <div class="x-flash x-flash--bad" role="alert"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 7v6M12 16.5v.5"/></svg><p>{{ $errors->first() }}</p></div>
@endif
