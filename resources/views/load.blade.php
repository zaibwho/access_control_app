<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Load Balance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h3>Load Balance</h3>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-secondary">Logout</button>
        </form>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }} — Total: {{ session('total') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('load.process') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">RFID Tag</label>
                    <input type="text" name="rfid_tag" value="{{ old('rfid_tag') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Load Amount</label>
                    <input type="number" step="0.01" name="load" value="{{ old('load') }}" class="form-control" required>
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary">Add Balance</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>