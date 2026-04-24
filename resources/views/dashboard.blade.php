<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Dashboard</title>


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 30px;
}


        .glass {
            width: 100%;
            max-width: 420px;
            margin: 16px;
            padding: 20px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 8px 32px rgba(127, 29, 29, 0.2);
        }


        .header {
 display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            color: #7f1d1d;
        }


        .header h6 {
            margin: 0;
            font-weight: 600;
        }


        .note-card {
            background: rgba(255,255,255,0.9);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            color: #7F1D1D;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }


        .note-title {
            font-size: 0.95rem;
            font-weight: 600;
        }


        .note-content {
            font-size: 0.8rem;
            opacity: 0.85;
        }


        .fab {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #7f1d1d;
            color: #FFD700;
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(127, 29, 29, 0.4);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .fab:hover {
            background: #450a0a;
            transform: scale(1.1);
        }


        .empty-message {
            color: #7F1D1D;
            text-align: center;
            opacity: 0.8;
        }
            margin-top: 20px;
        }


        .add-note-card {
            background: rgba(255,255,255,0.95);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            color: #7F1D1D;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }


        .add-note-card input,
        .add-note-card textarea {
            background: rgba(255,255,255,0.8);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #7F1D1D;
        }


        .add-note-card input::placeholder,
        .add-note-card textarea::placeholder {
            color: rgba(127, 29, 29, 0.6);
        }
    </style>
</head>
<body>


<div class="glass">


    <!-- Header -->
    <div class="header">
        <h6>Hello, {{ auth()->user()->name }}</h6>


        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm w-100 text-white" style="background-color: #7f1d1d; border-color: #7f1d1d;" onmouseover="this.style.backgroundColor='#450a0a'" onmouseout="this.style.backgroundColor='#7f1d1d'">Logout</button>
        </form>
    </div>
<div class="add-note-card">
        <form method="POST" action="/notes">
            @csrf
            <div class="mb-2">
                <input type="text" name="title" class="form-control" placeholder="Title" required>
            </div>
            <div class="mb-2">
                <textarea name="content" class="form-control" rows="3" placeholder="Content" required></textarea>
            </div>
            <button type="submit" class="btn w-100 text-white" style="background-color: #7f1d1d; border-color: #7f1d1d;" onmouseover="this.style.backgroundColor='#450a0a'" onmouseout="this.style.backgroundColor='#7f1d1d'">Add Note</button>
        </form>
    </div>


    
    @if(isset($notes) && count($notes) > 0)
        @foreach($notes as $note)
            <div class="note-card">
                <div class="note-title">{{ $note->title }}</div>
                <div class="note-content">{{ $note->content }}</div>


                <form method="POST" action="/notes/{{ $note->id }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm w-100 text-white" style="background-color: #7f1d1d; border-color: #7f1d1d;" onmouseover="this.style.backgroundColor='#450a0a'" onmouseout="this.style.backgroundColor='#7f1d1d'">Delete</button>
                </form>
            </div>
        @endforeach
    @else
        <div class="empty-message">No notes yet. Add one above!</div>
    @endif


</div>


</body>
</html>
