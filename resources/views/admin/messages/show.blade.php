@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Message from {{ $message->name }}</h1>
    <a href="{{ route('admin.messages.index') }}" style="color: #666; font-size: 0.8rem;">&larr; Back to Inbox</a>
</div>

<div class="card" style="max-width: 800px;">
    <div style="border-bottom: 1px solid #eee; padding-bottom: 1.5rem; margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <div>
                <h3 style="margin-bottom: 0.5rem;">{{ $message->subject ?? '(No Subject)' }}</h3>
                <p style="color: #64748b; font-size: 0.9rem;">From: <strong>{{ $message->name }}</strong></p>
                @if($message->email)
                    <p style="color: #64748b; font-size: 0.9rem;">Email: {{ $message->email }}</p>
                @endif
                @if($message->phone)
                    <p style="color: #64748b; font-size: 0.9rem;">Phone: {{ $message->phone }}</p>
                @endif
            </div>
            <div style="text-align: right; color: #94a3b8; font-size: 0.8rem;">
                {{ $message->created_at->format('F d, Y \a\t h:i A') }}
            </div>
        </div>
    </div>

    <div style="line-height: 1.8; color: #334155; min-height: 200px; white-space: pre-wrap;">{{ $message->message }}</div>

    <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e2e8f0; display: flex; gap: 1rem;">
        @if($message->email)
            <a href="mailto:{{ $message->email }}" class="btn">Reply via Email</a>
        @endif
        @if($message->phone)
            <a href="tel:{{ $message->phone }}" class="btn" style="background: #64748b;">Call Customer</a>
        @endif
        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" style="margin-left: auto;">
            @csrf @method('DELETE')
            <button type="submit" class="btn" style="background: #f1f5f9; color: #ef4444; border: 1px solid #fecaca;" onclick="return confirm('Are you sure?')">Delete Permanently</button>
        </form>
    </div>
</div>
@endsection
