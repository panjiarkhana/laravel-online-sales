@if(session('success'))
    <div class="card" style="border-left: 4px solid #16a34a; background: #f0fdf4; color: #166534; margin-bottom: 16px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="card" style="border-left: 4px solid #dc2626; background: #fef2f2; color: #991b1b; margin-bottom: 16px;">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="border-left: 4px solid #dc2626; background: #fef2f2; color: #991b1b; margin-bottom: 16px;">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif