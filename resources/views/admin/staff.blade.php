@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Manage Staff</h1>
    <p class="text-slate-400 text-sm mt-0.5">Create and manage HOD and Lecturer accounts</p>
  </div>
  <button onclick="openModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
    + Add Staff
  </button>
</div>

@if(session('success'))
<div class="flex items-start gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
  <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
  <span>{{ session('success') }}</span>
</div>
@endif

{{-- Filters --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.staff.index') }}" class="flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[200px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Search by name or email"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
    </div>
    <div class="min-w-[140px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Role</label>
      <select name="role" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Roles</option>
        <option value="hod" {{ request('role') == 'hod' ? 'selected' : '' }}>HOD</option>
        <option value="lecturer" {{ request('role') == 'lecturer' ? 'selected' : '' }}>Lecturer</option>
      </select>
    </div>
    <div class="min-w-[180px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
      <select name="department_id" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Departments</option>
        @foreach($departments as $dept)
        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="flex gap-2">
      <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Filter</button>
      <a href="{{ route('admin.staff.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Reset</a>
    </div>
  </form>
</div>

{{-- Staff Table --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-slate-50 border-b border-slate-100">
      <tr>
        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Email</th>
        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Role</th>
        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Department</th>
        <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-slate-50">
      @forelse($staff as $member)
      <tr class="hover:bg-slate-50 transition-colors">
        <td class="px-5 py-4 font-semibold text-slate-900">{{ $member->name }}</td>
        <td class="px-5 py-4 text-slate-500">{{ $member->email }}</td>
        <td class="px-5 py-4">
          @if($member->role === 'hod')
            <span class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-purple-200">HOD</span>
          @else
            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-blue-200">Lecturer</span>
          @endif
        </td>
        <td class="px-5 py-4 text-slate-600">{{ $member->department?->name ?? '—' }}</td>
        <td class="px-5 py-4">
          <div class="flex items-center gap-2">
            <button
              onclick="openEditModal({{ json_encode(['id' => $member->id, 'name' => $member->name, 'email' => $member->email, 'role' => $member->role, 'department_id' => $member->department_id]) }})"
              class="text-xs bg-slate-100 hover:bg-emerald-100 hover:text-emerald-700 text-slate-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
              Edit
            </button>
            <form action="{{ route('admin.staff.destroy', $member->id) }}" method="POST" class="delete-form">
              @csrf
              @method('DELETE')
              <button type="button" onclick="confirmDelete(this.closest('form'))"
                class="text-xs bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
                Delete
              </button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="px-5 py-10 text-center text-slate-400 text-sm">No staff members found.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Create Modal --}}
<div id="createModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
    <div class="flex items-center justify-between p-6 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Add Staff Member</h2>
      <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form action="{{ route('admin.staff.store') }}" method="POST" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Full Name</label>
        <input type="text" name="name" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Email</label>
        <input type="email" name="email" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Password</label>
        <input type="password" name="password" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Role</label>
        <select name="role" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="hod">Head of Department (HOD)</option>
          <option value="lecturer">Lecturer</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
        <select name="department_id" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="">Select Department</option>
          @foreach($departments as $dept)
          <option value="{{ $dept->id }}">{{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="closeModal()" class="px-4 py-2.5 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Cancel</button>
        <button type="submit" class="px-4 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors">Create Staff</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
    <div class="flex items-center justify-between p-6 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Edit Staff Member</h2>
      <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="p-6 space-y-4">
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Full Name</label>
        <input type="text" id="edit-name" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Email</label>
        <input type="email" id="edit-email" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">New Password <span class="text-slate-300 normal-case font-normal">(leave blank to keep current)</span></label>
        <input type="password" id="edit-password"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Role</label>
        <select id="edit-role"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="hod">Head of Department (HOD)</option>
          <option value="lecturer">Lecturer</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
        <select id="edit-department"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="">Select Department</option>
          @foreach($departments as $dept)
          <option value="{{ $dept->id }}">{{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Cancel</button>
        <button type="button" onclick="saveEdit()" class="px-4 py-2.5 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let currentEditId = null;

function openModal() {
  document.getElementById('createModal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('createModal').classList.add('hidden');
}

function openEditModal(data) {
  currentEditId = data.id;
  document.getElementById('edit-name').value = data.name;
  document.getElementById('edit-email').value = data.email;
  document.getElementById('edit-role').value = data.role;
  document.getElementById('edit-department').value = data.department_id || '';
  document.getElementById('edit-password').value = '';
  document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
  document.getElementById('editModal').classList.add('hidden');
}

function saveEdit() {
  const payload = {
    name: document.getElementById('edit-name').value,
    email: document.getElementById('edit-email').value,
    role: document.getElementById('edit-role').value,
    department_id: document.getElementById('edit-department').value,
    password: document.getElementById('edit-password').value,
    _method: 'PUT',
    _token: csrfToken,
  };

  fetch(`/admin/staff/${currentEditId}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
    body: JSON.stringify(payload),
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      closeEditModal();
      window.location.reload();
    }
  });
}

function confirmDelete(form) {
  if (confirm('Are you sure you want to delete this staff member?')) {
    form.submit();
  }
}

// Close modals on backdrop click
document.getElementById('createModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
document.getElementById('editModal').addEventListener('click', function(e) {
  if (e.target === this) closeEditModal();
});
</script>
@endsection
