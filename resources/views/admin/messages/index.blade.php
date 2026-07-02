@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Member Inquiries</h1>
</div>

<div class="card">
    <form action="{{ route('admin.messages.index') }}" method="GET" class="filter-bar">
        <div class="form-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name, email, or message content...">
        </div>
        <button type="submit" class="btn" style="padding: 0.8rem 2rem;">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.messages.index') }}" class="btn" style="background: #e2e8f0; color: #64748b; padding: 0.8rem 2rem;">Clear</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Sender</th>
                <th>Subject</th>
                <th>Received At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
            <tr style="{{ !$msg->is_read ? 'font-weight: 600;' : 'opacity: 0.7;' }}">
                <td>
                    @if(!$msg->is_read)
                        <span style="color: var(--primary); font-size: 0.7rem; background: rgba(230, 57, 70, 0.1); padding: 0.2rem 0.5rem; border-radius: 10px;">NEW</span>
                    @else
                        <span style="color: #888; font-size: 0.7rem;">READ</span>
                    @endif
                </td>
                <td>{{ $msg->name }} @if($msg->email)<br><small>{{ $msg->email }}</small>@endif</td>
                <td>{{ $msg->subject ?? '(No Subject)' }}</td>
                <td>{{ $msg->created_at->diffForHumans() }}</td>
                <td>
                    <a href="{{ route('admin.messages.show', $msg->id) }}" style="color: blue; margin-right: 1.5rem;">View</a>
                    <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 3rem; color: #94a3b8;">No messages found in your inbox.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        {{ $messages->appends(request()->query())->links() }}
    </div>
</div>
@endsection
