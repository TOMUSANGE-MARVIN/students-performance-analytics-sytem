@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Manage Admin Users</h1>
    <p class="text-slate-400 text-sm mt-0.5">Create and manage administrator accounts</p>
  </div>
  <button onclick="openModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
    + Add Admin
  </button>
</div>

@if(session('success'))
<div class="flex items-start gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
  <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
  <span>{{ session('success') }}</span>
</div>
@endif

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[200px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Search by name or email"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
    </div>

    <div class="min-w-[160px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Role</label>
      <select name="role" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Roles</option>
        @foreach($roles as $role)
        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>
          {{ ucfirst(str_replace('_', ' ', $role)) }}
        </option>
        @endforeach
      </select>
    </div>

    <div class="flex items-end">
      <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
        Search
      </button>
    </div>
  </form>
</div>

@if ($users->count())
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Email</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Role</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Created At</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @foreach($users as $user)
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $user->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $user->email }}</td>
          <td class="px-5 py-3.5 text-sm">
            @if($user->role === 'super_admin')
              <span class="inline-flex items-center gap-1.5 bg-violet-50 text-violet-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-violet-100">Super Admin</span>
            @elseif($user->role === 'admin')
              <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-100">Admin</span>
            @else
              <span class="inline-flex items-center gap-1.5 bg-slate-50 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-full border border-slate-200">{{ ucfirst($user->role) }}</span>
            @endif
          </td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $user->created_at->format('d M Y') }}</td>
          <td class="px-5 py-3.5 text-sm">
            <div class="flex gap-2">
              <button onclick='openEditModal(@json($user))' class="text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-lg transition-colors">Edit</button>
              <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-user-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-red-50 hover:text-red-600 border border-slate-200 hover:border-red-200 px-3 py-1.5 rounded-lg transition-colors">
                  Delete
                </button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@else
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="py-16 text-center">
    <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    <p class="text-slate-500 font-semibold">No users found</p>
    <p class="text-slate-400 text-sm mt-1">Try adjusting your search criteria.</p>
  </div>
</div>
@endif

<!-- Add Admin Modal -->
<div id="userModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center">
  <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Add New Admin</h2>
      <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="p-6 space-y-4 overflow-y-auto">
      <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Name</label>
            <input type="text" name="name" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Email</label>
            <input type="email" name="email" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Password</label>
            <input type="password" name="password" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Role</label>
            <select name="role" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" required>
              <option value="admin">Admin</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Departments</label>
            <div class="flex flex-wrap gap-3 text-sm text-slate-700">
              @foreach (['Electrical', 'Mechanical', 'Computer', 'Civil'] as $dept)
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="departments[]" value="{{ $dept }}" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                <span>{{ $dept }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Semesters</label>
            <div class="flex flex-wrap gap-3 text-sm text-slate-700">
              @for ($i = 1; $i <= 8; $i++)
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="semesters[]" value="{{ $i }}" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                <span>{{ $i }}</span>
              </label>
              @endfor
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Divisions</label>
            <div class="flex flex-wrap gap-3 text-sm text-slate-700">
              @foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'] as $div)
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="divisions[]" value="{{ $div }}" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                <span>{{ $div }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Create</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Admin Modal -->
<div id="editAdminModal" class="fixed inset-0 hidden items-center justify-center z-50 bg-slate-900/60 backdrop-blur-sm flex justify-center items-center gap-2">
  <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Edit Admin</h2>
      <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="p-6 space-y-4 overflow-y-auto">
      <form id="editAdminForm">
        @csrf
        @method('PUT')
        <input type="hidden" id="edit-id">

        <div class="space-y-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Name</label>
            <input type="text" id="edit-name" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Email</label>
            <input type="email" id="edit-email" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" required>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Role</label>
            <select id="edit-role" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
              <option value="admin">Admin</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Departments</label>
            <div class="flex flex-wrap gap-3 text-sm text-slate-700" id="edit-departments">
              @foreach (['Electrical', 'Mechanical', 'Computer', 'Civil'] as $dept)
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="departments[]" value="{{ $dept }}" class="edit-dept-checkbox rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                <span>{{ $dept }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Semesters</label>
            <div class="flex flex-wrap gap-3 text-sm text-slate-700" id="edit-semesters">
              @for ($i = 1; $i <= 8; $i++)
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="semesters[]" value="{{ $i }}" class="edit-sem-checkbox rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                <span>{{ $i }}</span>
              </label>
              @endfor
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Divisions</label>
            <div class="flex flex-wrap gap-3 text-sm text-slate-700" id="edit-divisions">
              @foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'] as $div)
              <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="divisions[]" value="{{ $div }}" class="edit-div-checkbox rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                <span>{{ $div }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    const BASE_URL = "{{ url('admin/users') }}";

    function openEditModal(user) {
        console.log("USER DATA:", user);

        document.getElementById('edit-id').value = user.id;
        document.getElementById('edit-name').value = user.name;
        document.getElementById('edit-email').value = user.email;
        document.getElementById('edit-role').value = user.role;

        // Uncheck all checkboxes first
        document.querySelectorAll('.edit-dept-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.edit-sem-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.edit-div-checkbox').forEach(cb => cb.checked = false);

        // Parse JSON strings to arrays if needed
        const departments = typeof user.departments === 'string' ? JSON.parse(user.departments) : user.departments || [];
        const semesters = typeof user.semesters === 'string' ? JSON.parse(user.semesters) : user.semesters || [];
        const divisions = typeof user.divisions === 'string' ? JSON.parse(user.divisions) : user.divisions || [];

        // Pre-check department checkboxes
        departments.forEach(dept => {
            const checkbox = document.querySelector(`.edit-dept-checkbox[value="${String(dept)}"]`);
            if (checkbox) checkbox.checked = true;
        });

        // Pre-check semester checkboxes
        semesters.forEach(sem => {
            const checkbox = document.querySelector(`.edit-sem-checkbox[value="${String(sem)}"]`);
            if (checkbox) checkbox.checked = true;
        });

        divisions.forEach(div => {
            const checkbox = document.querySelector(`.edit-div-checkbox[value="${String(div)}"]`);
            if (checkbox) checkbox.checked = true;
        });

        // Show modal
        document.getElementById('editAdminModal').classList.remove('hidden');
    }


    function closeEditModal() {
        document.getElementById('editAdminModal').classList.add('hidden');
    }

    document.getElementById('editAdminForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const id = document.getElementById('edit-id').value;
        const name = document.getElementById('edit-name').value;
        const email = document.getElementById('edit-email').value;
        const role = document.getElementById('edit-role').value;

        const departments = Array.from(document.querySelectorAll('.edit-dept-checkbox:checked')).map(cb => cb.value);
        const semesters = Array.from(document.querySelectorAll('.edit-sem-checkbox:checked')).map(cb => cb.value);
        const divisions = Array.from(document.querySelectorAll('.edit-div-checkbox:checked')).map(cb => cb.value);

        fetch( `${BASE_URL}/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    name,
                    email,
                    role,
                    departments,
                    semesters,
                    divisions
                })
            })
            .then(response => {
                if (response.ok) {
                    location.reload();
                } else {
                    return response.json().then(data => {
                        throw data
                    });
                }
            })
            .catch(error => {
                alert(error.message || 'Something went wrong.');
            });
    });

    function openModal() {
        document.getElementById('userModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    document.querySelectorAll('.delete-user-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Delete User Account?',
                html: `<div class="text-left">
                <p class="mb-2">You are about to delete <strong>${this.closest('tr').querySelector('td:first-child')?.textContent || 'this user'}</strong>'s account.</p>
                <p class="text-green-600 font-semibold">This will permanently remove all user data!</p>
            </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#777777',
                confirmButtonText: 'Delete Account',
                cancelButtonText: 'Keep User',
                background: '#ffffff',
                backdrop: `
                rgba(0,0,0,0.4)
                url("/images/warning-pattern.png")
                left top
                repeat
            `,
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = `<span class="inline-block animate-spin">⏳</span> Deleting...`;
                    submitBtn.disabled = true;

                    this.submit();
                }
            });
        });
    });
</script>
@endsection
