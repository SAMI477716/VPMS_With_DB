<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("<div class='card'><h3 style='color:red;'>Access Denied</h3><p>Please login to access your dashboard.</p></div>");
}

$current_user = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <h3>User Panel</h3>
        <p style="font-size: 0.85em; padding: 0 20px; color: #666;">Welcome, <strong><?php echo $full_name; ?></strong></p>
        <hr style="margin: 10px 20px; border: 0; border-top: 1px solid #eee;">
        <ul>
            <li><a class="sidebar-link active-link" data-tab="dash-overview">Overview</a></li>
            <li><a class="sidebar-link" data-tab="register-vehicle">Register Vehicle</a></li>
            <li><a class="sidebar-link" data-tab="view-vehicles">My Vehicles</a></li>
            <li><a class="sidebar-link" data-tab="dash-notif">Notifications <span class="badge">1</span></a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div id="dash-overview" class="tab-content active-tab">
            <h3>Status: <span style="color:green">Active</span></h3>
            <img src="Rule_image.jpg" alt="Parking Rule Notice" style="width:100%; max-width:700px; display:block; margin:20px auto; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
            <div class="card">
                <h4>About This Parking Page</h4>
                <p style="line-height:1.7;">This is the parking management page for Hawassa University. You can register your vehicle by entering the plate number, model, and color.</p>
                <p style="line-height:1.7; color:green; font-weight:bold;">Successfully registered vehicles are authorized to park inside the campus.</p>
            </div>
        </div>

        <div id="register-vehicle" class="tab-content">
            <div class="registration-card">
                <h3>Register a New Vehicle</h3>
                <form action="includes/register_vehicle.php" method="POST">
                    <div class="form-group">
                        <label>Plate Number</label>
                        <input type="text" name="plate_number" required placeholder="e.g. AA-3-A12345">
                    </div>
                    <div class="form-group">
                        <label>Vehicle Type</label>
                        <select name="vehicle_type" required>
                            <option value="Car">Car</option>
                            <option value="Motorcycle">Motorcycle</option>
                            <option value="Truck">Truck</option>
                            <option value="Bicycle">Bicycle</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Model / Brand</label>
                        <input type="text" name="model" required placeholder="e.g. Toyota Vitz">
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="vehicle_color" required placeholder="e.g. Blue, Red...">
                    </div>
                    <button type="submit" class="submit-btn">Save Vehicle</button>
                </form>
            </div>
        </div>

        <div id="view-vehicles" class="tab-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>My Registered Vehicles</h3>
                <input type="text" id="vehicleSearch" placeholder="Search plates..." style="padding: 8px 15px; border: 1px solid #ddd; border-radius: 6px; width: 250px;">
            </div>
            
            <table style="width:100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding:12px; border: 1px solid #ddd; text-align: left;">Plate</th>
                        <th style="padding:12px; border: 1px solid #ddd; text-align: left;">Type</th>
                        <th style="padding:12px; border: 1px solid #ddd; text-align: left;">Model</th>
                        <th style="padding:12px; border: 1px solid #ddd; text-align: left;">Color</th>
                        <th style="padding:12px; border: 1px solid #ddd; text-align: left;">Reg. Date</th>
                        <th style="padding:12px; border: 1px solid #ddd; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody id="vehicleTable">
                    <?php
                    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE user_id = ? ORDER BY reg_date DESC");
                    $stmt->bind_param("s", $current_user);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td style='padding:10px; border: 1px solid #ddd;'>{$row['plate_number']}</td>
                                <td style='padding:10px; border: 1px solid #ddd;'>{$row['vehicle_type']}</td>
                                <td style='padding:10px; border: 1px solid #ddd;'>{$row['model']}</td>
                                <td style='padding:10px; border: 1px solid #ddd;'>{$row['color']}</td>
                                <td style='padding:10px; border: 1px solid #ddd;'>{$row['reg_date']}</td>
                                <td style='padding:10px; border: 1px solid #ddd; text-align: center;'>
                                    <button class='btn' style='background: #ef4444; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 0.8rem;' 
                                    onclick=\"deleteUserVehicle('{$row['plate_number']}')\">Delete</button>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding:20px;'>No vehicles registered yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div id="dash-notif" class="tab-content">
            <h3>Notifications</h3>
            <div class="card">
                <ul style="list-style:none; padding:0;">
                    <li style="padding:12px; border-bottom:1px solid #eee;">🚗 <strong>System Ready</strong><br>Welcome to the new Hawassa University VPMS.</li>
                </ul>
            </div>
        </div>
    </main>
</div>