<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Users</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f6fb;
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 240px;
            background: #1e293b;
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 40px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        /* ===== MAIN CONTENT ===== */
        .main {
            flex: 1;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 26px;
            color: #1e293b;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 14px;
            text-transform: uppercase;
        }

        tr:not(:last-child) {
            border-bottom: 1px solid #e5e7eb;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-admin {
            background: #dcfce7;
            color: #166534;
        }

        .badge-user {
            background: #e0e7ff;
            color: #3730a3;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <h2>👑 Admin Panel</h2>

        <a href="#" class="active">👥 Users</a>
        <a href="#">📄 Events</a>
        <a href="#">⭐ Bookmarks</a>
        <a href="#">⚙️ Settings</a>

        <form method="POST" action="{{ route('logout') }}" style="margin-top: 40px;">
            @csrf
            <button type="submit"
                style="
                    width: 100%;
                    padding: 10px;
                    border: none;
                    border-radius: 8px;
                    background: #ef4444;
                    color: white;
                    cursor: pointer;
                ">
                Logout
            </button>
        </form>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main">

        <div class="header">
            <h1>Registered Users</h1>
        </div>

        <div class="card">
            @if ($users->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td style="display: flex; align-items: center; gap: 10px;">
                                    <img
                                        class="avatar"
                                        src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}"
                                        alt="avatar"
                                    >
                                    {{ $user->name }}
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->isAdmin())
                                        <span class="badge badge-admin">Admin</span>
                                    @else
                                        <span class="badge badge-user">User</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty">
                    No users found.
                </div>
            @endif
        </div>

    </div>

</body>
</html>
