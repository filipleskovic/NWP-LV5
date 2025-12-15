<x-layout>
    <h1 style="text-align:center; margin-bottom:20px;">My Tasks</h1>

    @if(session('success'))
        <div style="padding:10px; background-color:#cfffcf; border:1px solid #38c172; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin-bottom:20px;">
        <a href="/dashboard" style="padding:10px 15px; background-color:#3490dc; color:white; text-decoration:none; border-radius:5px; margin-right:10px;">Dashboard</a>
    </div>

    @if(Auth::user()->role === 'Professor')
        <div style="margin-bottom:20px;">
            <form action="{{ url('/professor/tasks') }}" method="POST" style="display:flex; flex-direction:column; gap:10px; max-width:400px;">
                @csrf
                <input type="text" name="title" placeholder="Title" required style="padding:5px; border-radius:4px; border:1px solid #ccc;">
                <input type="text" name="title_en" placeholder="Title (EN)" style="padding:5px; border-radius:4px; border:1px solid #ccc;">
                <textarea name="description" placeholder="Description" required style="padding:5px; border-radius:4px; border:1px solid #ccc;"></textarea>
                <select name="study_type" required style="padding:5px; border-radius:4px; border:1px solid #ccc;">
                    <option value="stručni">Stručni</option>
                    <option value="preddiplomski">Preddiplomski</option>
                    <option value="diplomski">Diplomski</option>
                </select>
                <button type="submit" style="padding:5px 10px; background-color:#38c172; color:white; border:none; border-radius:4px; cursor:pointer;">Create Task</button>
            </form>
        </div>
    @endif

    <table style="width:100%; border-collapse: collapse; text-align:left;">
        <tr style="background-color:#f8f9fa;">
            <th style="padding:10px; border:1px solid #dee2e6;">Title</th>
            <th style="padding:10px; border:1px solid #dee2e6;">Students</th>
            <th style="padding:10px; border:1px solid #dee2e6;">Action</th>
        </tr>
        @foreach($tasks as $task)
        <tr>
            <td style="padding:10px; border:1px solid #dee2e6;">{{ $task->title }}</td>
           <td style="padding:10px; border:1px solid #dee2e6;">
    @foreach($task->students as $student)
        <div>
            {{ $student->name }}
            @if($student->pivot->priority == 1)
                <span style="color:#e3342f; font-weight:bold;">(1st choice)</span>
            @endif

            @if(!$student->pivot->approved)
                <form action="{{ url('/professor/tasks/'.$task->id.'/approve') }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                    <button type="submit" class="px-2 py-1 bg-blue-600 text-white rounded">Approve</button>
                </form>
            @else
                <span class="text-green-600">Approved</span>
            @endif
        </div>
    @endforeach
</td>

            <td style="padding:10px; border:1px solid #dee2e6;"></td>
        </tr>
        @endforeach
    </table>
</x-layout>
