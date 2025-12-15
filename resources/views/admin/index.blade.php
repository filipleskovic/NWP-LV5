<x-layout>
    <div style="margin: 20px;">
        <h1 style="text-align:center; margin-bottom:20px;">Admin Panel - Manage Roles</h1>

        <div style="margin-bottom: 20px;">
            <a href="/dashboard" style="padding: 10px 15px; background-color: #3490dc; color: white; text-decoration: none; border-radius: 5px; margin-right:10px;">Dashboard</a>
            <a href="/tasks" style="padding: 10px 15px; background-color: #38c172; color: white; text-decoration: none; border-radius: 5px;">Tasks</a>
        </div>

        @if(session('success'))
            <div style="padding: 10px; background-color: #cfffcf; border: 1px solid #38c172; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <table style="width:100%; border-collapse: collapse; text-align: left;">
            <tr style="background-color: #f8f9fa;">
                <th style="padding: 10px; border: 1px solid #dee2e6;">Name</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Email</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Role</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Action</th>
            </tr>
            @foreach($users as $user)
            <tr>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $user->name }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $user->email }}</td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <form action="{{ url('/admin/'.$user->id.'/update-role') }}" method="POST" style="display:flex; align-items:center; gap:5px;">
                        @csrf
                        <select name="role" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                            <option value="Student" {{ $user->role == 'Student' ? 'selected' : '' }}>Student</option>
                            <option value="Professor" {{ $user->role == 'Professor' ? 'selected' : '' }}>Professor</option>
                            <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <button type="submit" style="padding: 5px 10px; background-color: #3490dc; color: white; border: none; border-radius: 4px; cursor: pointer;">Update</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-layout>
