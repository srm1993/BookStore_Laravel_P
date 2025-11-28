
@extends('adminlayout.default')
@section('content')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    main {
      padding-top: 100px; /* pushes content 100px from the top */
    }
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .dashboard-title {
      font-weight: 600;
      margin-bottom: 25px;
    }
    .card {
      border: none;
      border-radius: 10px;
    }
    .card h6 {
      font-size: 0.9rem;
      color: #fff;
      opacity: 0.9;
    }
    .card h3 {
      font-weight: 700;
      color: #fff;
    }
    .section-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <main class="p-4 mt-5">
    <h2 class="dashboard-title">📚 Bookstore Admin Dashboard</h2>

    <!-- Summary Cards -->
    <div class="row g-3">
      <div class="col-md-3">
        <div class="card bg-primary p-3 text-white">
          <h6>Total Books</h6>
          <h3>1,254</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-success p-3 text-white">
          <h6>Orders Today</h6>
          <h3>87</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-warning p-3 text-white">
          <h6>Monthly Revenue</h6>
          <h3>$5,320</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-danger p-3 text-white">
          <h6>Low Stock Alerts</h6>
          <h3>12</h3>
        </div>
      </div>
    </div>

    <!-- Top Selling Books & Recent Orders -->
    <div class="row mt-4">
      <div class="col-md-6">
        <div class="card p-3">
          <div class="section-title">Top Selling Books</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">The Silent Patient</li>
            <li class="list-group-item">Atomic Habits</li>
            <li class="list-group-item">It Ends With Us</li>
            <li class="list-group-item">The Alchemist</li>
            <li class="list-group-item">Verity</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card p-3">
          <div class="section-title">Recent Orders</div>
          <table class="table table-hover table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#1023</td>
                <td>John Doe</td>
                <td>$120.00</td>
                <td><span class="badge bg-success">Completed</span></td>
              </tr>
              <tr>
                <td>#1024</td>
                <td>Emma Stone</td>
                <td>$65.50</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
              </tr>
              <tr>
                <td>#1025</td>
                <td>Michael Scott</td>
                <td>$80.00</td>
                <td><span class="badge bg-danger">Cancelled</span></td>
              </tr>
              <tr>
                <td>#1026</td>
                <td>Lisa Ray</td>
                <td>$45.00</td>
                <td><span class="badge bg-success">Completed</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Insights Section -->
    <div class="row mt-4">
      <div class="col-md-6">
        <div class="card p-3">
          <div class="section-title">Low Stock Items</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Book Lovers — 3 left</li>
            <li class="list-group-item">Dune — 2 left</li>
            <li class="list-group-item">Educated — 5 left</li>
            <li class="list-group-item">The Power of Habit — 4 left</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-3">
          <div class="section-title">Recent Customer Feedback</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Sarah J.:</strong> “Great selection of books!”</li>
            <li class="list-group-item"><strong>Tom K.:</strong> “Fast delivery and good packaging.”</li>
            <li class="list-group-item"><strong>Anne P.:</strong> “Wish you had more discounts.”</li>
            <li class="list-group-item"><strong>Mark W.:</strong> “Excellent customer support!”</li>
          </ul>
        </div>
      </div>
    </div>

  </main>

