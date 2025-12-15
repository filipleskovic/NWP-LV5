<x-layout>
    <h1 style="text-align:center; margin-bottom:20px;">Available Tasks</h1>

    @if(session('success'))
        <div style="padding:10px; background-color:#cfffcf; border:1px solid #38c172; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:10px; background-color:#ffcfcf; border:1px solid #e3342f; margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    <div style="margin-bottom:20px;">
        <a href="/dashboard" style="padding:10px 15px; background-color:#3490dc; color:white; text-decoration:none; border-radius:5px;">Dashboard</a>
    </div>

    <table style="width:100%; border-collapse: collapse; text-align:left;">
        <tr style="background-color:#f8f9fa;">
            <th style="padding:10px; border:1px solid #dee2e6;">Title</th>
            <th style="padding:10px; border:1px solid #dee2e6;">Professor</th>
            <th style="padding:10px; border:1px solid #dee2e6;">Study Type</th>
            <th style="padding:10px; border:1px solid #dee2e6;">Action</th>
        </tr>
        @foreach($tasks as $task)
        <tr>
            <td style="padding:10px; border:1px solid #dee2e6;">{{ $task->title }}</td>
            <td style="padding:10px; border:1px solid #dee2e6;">{{ $task->professor->name }}</td>
            <td style="padding:10px; border:1px solid #dee2e6;">{{ $task->study_type }}</td>
            <td style="padding:10px; border:1px solid #dee2e6;">
                @if(in_array($task->id, $appliedTaskIds))
                    <span style="color:#3490dc;">Already Applied</span>
                @elseif($task->students()->wherePivot('priority', 1)->exists())
                    <span style="color:#e3342f;">Taken</span>
                @else
                    <form action="{{ url('/tasks/'.$task->id.'/apply') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                style="padding:5px 10px; background-color:#38c172; color:white; border:none; border-radius:4px; cursor:pointer;">
                            Apply
                        </button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</x-layout>
