@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Follow-Up Records</h1>
    <p class="text-slate-400 text-sm mt-0.5">Track and manage student follow-up history</p>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.followups') }}" class="flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[200px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Search by name or enrollment"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
    </div>

    <div class="min-w-[140px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Academic Year</label>
      <select name="academic_year" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Academic Years</option>
        @foreach($academicYears as $ay)
        <option value="{{ $ay }}" {{ request('academic_year') == $ay ? 'selected' : '' }}>{{ $ay }}</option>
        @endforeach
      </select>
    </div>

    <div class="min-w-[180px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
      <select name="department_id" id="filterDepartment" onchange="loadFilterCourses(this.value)"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Departments</option>
        @foreach($departments as $dept)
        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="min-w-[180px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course</label>
      <select name="course_id" id="filterCourse"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Courses</option>
        @foreach($courses as $course)
        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="min-w-[110px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Year</label>
      <select name="current_year" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Years</option>
        @for($i = 1; $i <= 6; $i++)
        <option value="{{ $i }}" {{ request('current_year') == $i ? 'selected' : '' }}>Year {{ $i }}</option>
        @endfor
      </select>
    </div>

    <div class="min-w-[130px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Semester</label>
      <select name="current_semester" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Semesters</option>
        @for($i = 1; $i <= 12; $i++)
        <option value="{{ $i }}" {{ request('current_semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
        @endfor
      </select>
    </div>

    <div class="flex items-end">
      <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
        Search
      </button>
    </div>
  </form>
</div>

@if ($students->count())
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Enrollment No</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @forelse ($students as $student)
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $student->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->enrollment_no }}</td>
          <td class="px-5 py-3.5 text-sm">
            <button
              onclick="openFollowupModal({{ $student->id }})"
              class="text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-lg transition-colors">
              View
            </button>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="3" class="px-5 py-3.5 text-center text-slate-400 text-sm">No students found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@else
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="py-16 text-center">
    <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    <p class="text-slate-500 font-semibold">No students found</p>
    <p class="text-slate-400 text-sm mt-1">Try adjusting your search criteria.</p>
  </div>
</div>
@endif

<div class="mt-4">
  {{ $students->links() }}
</div>

<!-- Follow-up Modal -->
<div id="followupModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden">
  <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Follow-Up History</h2>
      <button onclick="closeFollowupModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <div class="p-6 overflow-y-auto flex-1 space-y-4">
      <div class="flex gap-6 text-sm">
        <div><span class="font-semibold text-slate-500">Name:</span> <span id="followupStudentName" class="text-slate-900 font-medium"></span></div>
        <div><span class="font-semibold text-slate-500">Enrollment No:</span> <span id="followupStudentEnroll" class="text-slate-900 font-medium"></span></div>
      </div>

      <div id="followupList" class="space-y-3">
        <!-- Follow-up items will be inserted here dynamically -->
      </div>

      <!-- Add follow-up form -->
      <form id="addFollowupForm" class="mt-2">
        @csrf
        <input type="hidden" name="student_id" id="followupStudentId">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Add Follow-Up</p>
        <div class="grid grid-cols-2 gap-3 mb-3">
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Date</label>
            <input type="date" name="followup_date" required class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Remark</label>
            <input type="text" name="remark" placeholder="Remark" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          </div>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="closeFollowupModal()" class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">Cancel</button>
          <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Add Follow-Up</button>
        </div>
      </form>

      <form id="editFollowupForm" class="mt-2 hidden">
        @csrf
        @method('PUT')
        <input type="hidden" id="editFollowupId">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Edit Follow-Up</p>
        <div class="grid grid-cols-2 gap-3 mb-3">
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Date</label>
            <input type="date" id="editFollowupDate" required class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Remark</label>
            <input type="text" id="editRemark" placeholder="Remark" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          </div>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="cancelEdit()" class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">Cancel</button>
          <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Configure global SweetAlert with your theme
  const SwalTheme = Swal.mixin({
    background: '#ffffff',
    color: '#000000',
    confirmButtonColor: '#16a34a',
    cancelButtonColor: '#777777',
    customClass: {
      popup: 'border-t-4 border-[#16a34a]'
    }
  });

  let selectedStudentId = null;

  function openFollowupModal(studentId) {
    selectedStudentId = studentId;

    fetch(`followups/${studentId}`)
      .then(res => res.json())
      .then(data => {
        document.getElementById('followupStudentId').value = data.student.id;
        document.getElementById('followupStudentName').textContent = data.student.name || 'N/A';
        document.getElementById('followupStudentEnroll').textContent = data.student.enrollment_no || 'N/A';

        const listContainer = document.getElementById('followupList');
        listContainer.innerHTML = '';

        if (data.followups.length === 0) {
          listContainer.innerHTML = `<div class="text-slate-400 text-sm py-2">No follow-up history available.</div>`;
        } else {
          data.followups.forEach(f => {
            const item = document.createElement('div');
            item.className = 'border border-slate-100 p-3.5 rounded-xl bg-slate-50 flex justify-between items-start';
            item.innerHTML = `
                        <div class="text-sm">
                            <div><span class="font-semibold text-slate-500">Date:</span> <span class="text-slate-900">${f.followup_date}</span></div>
                            <div><span class="font-semibold text-slate-500">Remark:</span> <span class="text-slate-900">${f.remark || '-'}</span></div>
                            <div class="text-xs mt-1 text-slate-400">
                                Created by: <span class="text-emerald-600 font-medium">${f.created_by}</span> &nbsp;|&nbsp;
                                Last modified by: <span class="text-emerald-600 font-medium">${f.updated_by}</span>
                            </div>
                        </div>
                        <div class="flex gap-2 shrink-0 ml-4">
                            <button onclick="editFollowup(${f.id}, '${f.followup_date}', \`${f.remark ?? ''}\`)" class="text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-lg transition-colors">Edit</button>
                            <button onclick="deleteFollowup(${f.id}, this)" class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-red-50 hover:text-red-600 border border-slate-200 hover:border-red-200 px-3 py-1.5 rounded-lg transition-colors">Delete</button>
                        </div>
                    `;
            listContainer.appendChild(item);
          });
        }

        document.getElementById('followupModal').classList.remove('hidden');
      })
      .catch(err => {
        console.error('Error loading follow-ups:', err);
        SwalTheme.fire({
          icon: 'error',
          title: 'Error',
          text: 'Failed to load follow-up data',
          timer: 3000
        });
      });
  }

  function formatDateForInput(dateString) {
    const parts = dateString.split("-");
    if (parts.length !== 3) return "";
    return `${parts[2]}-${parts[1]}-${parts[0]}`;
  }

  function editFollowup(id, date, remark) {
    document.getElementById('addFollowupForm').classList.add('hidden');
    document.getElementById('editFollowupForm').classList.remove('hidden');
    document.getElementById('editFollowupId').value = id;
    document.getElementById('editFollowupDate').value = formatDateForInput(date);
    document.getElementById('editRemark').value = remark;
  }

  function cancelEdit() {
    document.getElementById('editFollowupForm').classList.add('hidden');
    document.getElementById('addFollowupForm').classList.remove('hidden');
    document.getElementById('editFollowupId').value = '';
    document.getElementById('editFollowupDate').value = '';
    document.getElementById('editRemark').value = '';
  }

  document.getElementById('editFollowupForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const id = document.getElementById('editFollowupId').value;
    const date = document.getElementById('editFollowupDate').value;
    const remark = document.getElementById('editRemark').value;

    fetch(`followups/${id}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json',
        },
        body: JSON.stringify({
          followup_date: date,
          remark: remark,
        }),
      })
      .then(res => res.json())
      .then(data => {
        SwalTheme.fire({
          icon: 'success',
          title: 'Updated',
          text: 'Follow-up updated successfully',
          timer: 2000
        });
        cancelEdit();
        openFollowupModal(selectedStudentId);
      })
      .catch(error => {
        console.error('Update failed:', error);
        SwalTheme.fire({
          icon: 'error',
          title: 'Error',
          text: 'Failed to update follow-up'
        });
      });
  });

  function closeFollowupModal() {
    document.getElementById('followupModal').classList.add('hidden');
  }

  document.getElementById('addFollowupForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch(`followups`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
      })
      .then(res => res.json())
      .then(response => {
        SwalTheme.fire({
          icon: 'success',
          title: 'Created',
          text: 'Follow-up added successfully',
          timer: 2000
        });
        openFollowupModal(formData.get('student_id'));
        form.reset();
      })
      .catch(err => {
        console.error('Error adding follow-up:', err);
        SwalTheme.fire({
          icon: 'error',
          title: 'Error',
          text: 'Failed to add follow-up'
        });
      });
  });

  function deleteFollowup(id, button) {
    SwalTheme.fire({
      title: 'Delete Follow-up?',
      html: `<div class="text-left">
            <p>Are you sure you want to delete this follow-up?</p>
            <p class="font-bold text-[#16a34a]">This action cannot be undone!</p>
        </div>`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Delete',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        button.innerHTML = `
                <span class="inline-flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Deleting...
                </span>
            `;
        button.disabled = true;

        fetch(`followups/${id}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
              'Accept': 'application/json'
            }
          })
          .then(res => {
            if (!res.ok) throw new Error(res.statusText);
            return res.json();
          })
          .then(() => {
            const element = button.closest('div');
            element.style.transition = 'all 0.3s ease';
            element.style.opacity = '0';
            element.style.height = '0';
            element.style.margin = '0';
            element.style.padding = '0';

            setTimeout(() => {
              element.remove();
              SwalTheme.fire({
                title: 'Deleted!',
                text: 'The follow-up has been removed.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
              });
            }, 300);
          })
          .catch(err => {
            console.error('Error deleting follow-up:', err);
            button.innerHTML = 'Delete';
            button.disabled = false;
            SwalTheme.fire({
              title: 'Error!',
              text: 'Failed to delete follow-up. Please try again.',
              icon: 'error'
            });
          });
      }
    });
  }
  function loadFilterCourses(departmentId) {
    const courseSelect = document.getElementById('filterCourse');
    courseSelect.innerHTML = '<option value="">All Courses</option>';
    if (!departmentId) return;
    fetch(`{{ url('/admin/api/departments') }}/${departmentId}/courses`)
      .then(r => r.json())
      .then(courses => {
        courses.forEach(c => {
          courseSelect.innerHTML += `<option value="${c.id}">${c.code} - ${c.name}</option>`;
        });
      });
  }
</script>
@endpush
