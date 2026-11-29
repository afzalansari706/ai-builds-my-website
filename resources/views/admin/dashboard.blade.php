<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AI Website Builder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #222;
        }

        .navbar {
            background: #172554;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .navbar form {
            margin: 0;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 30px;
            color: #172554;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .section h2 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
        }

        .empty {
            color: #64748b;
            padding: 15px 0;
        }

        @media (max-width: 600px) {
            .container {
                width: 94%;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .section {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>AI Website Builder | Admin</h2>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">

        <div class="welcome">
            <h1>Welcome, {{ auth()->user()->name }}!</h1>
            <p>Monitor and manage the entire website builder platform.</p>
        </div>

        <!-- Platform Statistics -->

        <div class="stats-grid">

            <div class="stat-card">
                <p>Total Registered Users</p>
                <h2>{{ $totalUsers }}</h2>
            </div>

            <div class="stat-card">
                <p>Business Owners</p>
                <h2>{{ $totalOwners }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Businesses</p>
                <h2>{{ $totalBusinesses }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Websites</p>
                <h2>{{ $totalWebsites }}</h2>
            </div>

            <div class="stat-card">
                <p>Published Websites</p>
                <h2>{{ $publishedWebsites }}</h2>
            </div>

            <div class="stat-card">
                <p>Draft Websites</p>
                <h2>{{ $draftWebsites }}</h2>
            </div>

            <div class="stat-card">
                <p>Customer Enquiries</p>
                <h2>{{ $totalEnquiries }}</h2>
            </div>

        </div>

        <!-- Recent Users -->

        <div class="section">

            <h2>Recently Registered Users</h2>

            @if($recentUsers->isEmpty())

                <p class="empty">No users registered yet.</p>

            @else

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recentUsers as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </div>

        <!-- Recent Businesses -->

        <div class="section">

            <h2>Recently Added Businesses</h2>

            @if($recentBusinesses->isEmpty())

                <p class="empty">No businesses registered yet.</p>

            @else

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Business Name</th>
                            <th>City</th>
                            <th>Business Type</th>
                            <th>Owner</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recentBusinesses as $business)
                            <tr>
                                <td>{{ $business->id }}</td>
                                <td>{{ $business->name }}</td>
                                <td>{{ $business->city }}</td>
                                <td>{{ $business->business_type }}</td>
                                <td>
                                    {{ $business->user?->name ?? 'Unassigned' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </div>

    </div>

</body>
</html>