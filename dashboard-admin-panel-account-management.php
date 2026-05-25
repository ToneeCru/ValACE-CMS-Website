<?php
session_start();

require "db.php";
$userEmail = $_SESSION['email'];

$sql = "SELECT * FROM users WHERE vc_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();

$row = $result->fetch_assoc();

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ValACE:Dashboard</title>
    <script src="https://kit.fontawesome.com/840376b21f.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
            <nav>
                <div class="navbar_top">
                    <p>The official website of Valenzuela City Library (ValACE)</p>
                    <div>
                        <p>Check our social media accounts:</p>
                        <a href="https://www.facebook.com/ValenzuelaCityLibraryValACE">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/valenzuelacitylibrary/">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com/valcitylibrary">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </div>
                </div>
                <div class="navbar_bottom">
                    <img src="images/ValACE_logo.png" alt="">
                    <ul class="nav_links" id="navLinks">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="https://library.valenzuela.gov.ph">OPAC</a></li>
                        <li><a href="programs&services.php">Programs & Services</a></li>
                        <li><a href="facilities.php">Facilities</a></li>
                        <li><a href="about-us.php">About Us</a></li>
                        <li><a href="login.php">Dashboard</a></li>
                    </ul>

                    <div class="hamburger" id="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </nav>
    </header>

    <div class="dashboard-container">
        <div class="sidebar">
            <div>
                <div class="user-info">
                    <img src="<?php echo htmlspecialchars($row['vc_profile']); ?>" alt="User Image" id="account-profilepic">
                    <h3 id="account-name"><?php echo htmlspecialchars($row['vc_name']); ?></h3>
                    <p id="account-identity"><?php echo ucfirst($row['vc_role']); ?></p>
                </div>
                <hr>
                <div class="nav-menu">
                    <a href="dashboard-admin-panel-calendar-management.php"><i class="fa-solid fa-calendar"></i>&nbsp; Calendar of Activities</a>
                    <a href="dashboard-admin-panel-account-management.php" class="active"><i class="fa-solid fa-user-group"></i>&nbsp; Manage Accounts</a>
                </div>
            </div>
            <div class="logout">
                <form method="GET" action="">
                    <input type="hidden" name="logout" value="true">
                    <button type="submit" class="logout"><i class="fa-solid fa-right-from-bracket"></i>&nbsp;Logout</button>
                </form>
            </div>
        </div>

        <div class="main-content">
            <h1>MANAGE ACCOUNTS</h1>
            <div class="event-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="action_label">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM users";
                        $resultUsers = $conn->query($query);

                        if ($resultUsers && $resultUsers->num_rows > 0):
                            while ($user = $resultUsers->fetch_assoc()):
                        ?>
                            <tbody class="event-row">
                                <tr>
                                    <td><?= htmlspecialchars($user['vc_name']) ?></td>
                                    <td><?= htmlspecialchars($user['vc_email']) ?></td>
                                    <td><?= htmlspecialchars($user['vc_role']) ?></td>
                                    <td class="action_buttons">
                                        <button class="btn btn-view">View</button>
                                        <button class="btn btn-edit">Edit</button>
                                        <button class="btn btn-delete">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <tr><td colspan="4">No users found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <button class="add-btn">Add User</button>
            </div>
        </div>
    </div>
    
    <!-- View User Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>User Details</h2>
            <div id="modalUserDetails" class="user-details">
                <div class="user-profile">
                    <img id="modal_user_profile" src="" alt="User Profile">
                </div>
                <div class="user-info">
                    <h4 id="modal_user_name"></h4>
                    <p id="modal_user_email"></p>
                    <p id="modal_user_role"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit User</h2>
            <form id="editUserForm" class="user-form">
                <input type="hidden" id="edit_user_id" name="user_id">
                <div class="form-group">
                    <label for="edit_user_name">Name:</label>
                    <input type="text" id="edit_user_name" name="user_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_user_email">Email:</label>
                    <input type="email" id="edit_user_email" name="user_email" required>
                </div>
                <div class="form-group">
                    <label for="edit_user_role">Role:</label>
                    <select id="edit_user_role" name="user_role" required>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_user_profile">Profile Picture:</label>
                    <input type="file" id="edit_user_profile" name="user_profile" accept="image/*">
                    <div id="current_profile" class="current-profile">
                        <img id="profile_preview" src="" alt="Current profile" style="max-width: 200px; margin-top: 10px;">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2>Add New User</h2>
            <form id="addUserForm" class="user-form">
                <div class="form-group">
                    <label for="user_name">Name:</label>
                    <input type="text" id="user_name" name="user_name" required>
                </div>
                <div class="form-group">
                    <label for="user_email">Email:</label>
                    <input type="email" id="user_email" name="user_email" required>
                </div>
                <div class="form-group">
                    <label for="user_password">Password:</label>
                    <input type="password" id="user_password" name="user_password" required>
                </div>
                <div class="form-group">
                    <label for="user_role">Role:</label>
                    <select id="user_role" name="user_role" required>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="user_profile">Profile Picture:</label>
                    <input type="file" id="user_profile" name="user_profile" accept="image/*" required>
                    <div id="new_profile_preview" class="current-profile" style="display: none;">
                        <img id="profile_preview_new" src="" alt="Profile preview" style="max-width: 200px; margin-top: 10px;">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" class="btn-save">Add User</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow-y: auto;
            padding: 20px;
        }

        .modal-content {
            background-color: #ffffff;
            margin: 20px auto;
            padding: 25px;
            border: 1px solid #888;
            width: 90%;
            max-width: 600px;
            border-radius: 12px;
            position: relative;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
        }

        /* Custom scrollbar styling */
        .modal-content::-webkit-scrollbar {
            width: 8px;
        }

        .modal-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .modal-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .modal-content::-webkit-scrollbar-thumb:hover {
            background: #666;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            right: 20px;
            top: 15px;
        }

        .close:hover {
            color: black;
        }

        .user-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-save, 
        .btn-cancel {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-save {
            background-color: #4CAF50;
            color: white;
        }

        .btn-cancel {
            background-color: #f44336;
            color: white;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            margin-top: 20px;
        }

        .user-profile img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-info {
            text-align: center;
        }

        .user-info h4 {
            font-size: 24px;
            margin: 10px 0;
        }

        .user-info p {
            font-size: 16px;
            color: #666;
            margin: 5px 0;
        }

        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                margin: 10px auto;
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-save,
            .btn-cancel {
                width: 100%;
            }
        }
    </style>

    <script>
        // Function to close view modal
        function closeModal() {
            document.getElementById("userModal").style.display = "none";
        }

        // Function to close edit modal
        function closeEditModal() {
            document.getElementById("editUserModal").style.display = "none";
        }

        // Function to close add modal
        function closeAddModal() {
            document.getElementById("addUserModal").style.display = "none";
            document.getElementById("addUserForm").reset();
            document.getElementById("new_profile_preview").style.display = "none";
        }

        // Add click event listeners to all view buttons
        document.querySelectorAll('.btn-view').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const name = row.cells[0].textContent;
                const email = row.cells[1].textContent;
                const role = row.cells[2].textContent;
                
                // Fetch user details
                fetch(`get_user.php?email=${encodeURIComponent(email)}`)
                    .then(res => res.json())
                    .then(user => {
                        document.getElementById('modal_user_profile').src = user.vc_profile;
                        document.getElementById('modal_user_name').textContent = user.vc_name;
                        document.getElementById('modal_user_email').textContent = user.vc_email;
                        document.getElementById('modal_user_role').textContent = `Role: ${user.vc_role}`;
                        
                        document.getElementById("userModal").style.display = "block";
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error loading user details. Please try again.');
                    });
            });
        });

        // Add click event listeners to all edit buttons
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const email = row.cells[1].textContent;
                
                // Fetch user details
                fetch(`get_user.php?email=${encodeURIComponent(email)}`)
                    .then(res => res.json())
                    .then(user => {
                        document.getElementById('edit_user_id').value = user.vc_id;
                        document.getElementById('edit_user_name').value = user.vc_name;
                        document.getElementById('edit_user_email').value = user.vc_email;
                        document.getElementById('edit_user_role').value = user.vc_role;
                        
                        // Show current profile if exists
                        if (user.vc_profile) {
                            document.getElementById('profile_preview').src = user.vc_profile;
                            document.getElementById('current_profile').style.display = 'block';
                        } else {
                            document.getElementById('current_profile').style.display = 'none';
                        }
                        
                        document.getElementById("editUserModal").style.display = "block";
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error loading user details. Please try again.');
                    });
            });
        });

        // Add click event listeners to all delete buttons
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const email = row.cells[1].textContent;
                const role = row.cells[2].textContent.trim().toLowerCase();
                
                if (role === 'admin') {
                    alert('Admin accounts cannot be deleted.');
                    return;
                }
                
                if (confirm('Are you sure you want to delete this staff account?')) {
                    const formData = new FormData();
                    formData.append('email', email);
                    
                    fetch('delete_user.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.closest('tr').remove();
                            alert('Staff account deleted successfully!');
                        } else {
                            alert('Error deleting staff account: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting staff account. Please try again.');
                    });
                }
            });
        });

        // Add click event listener to Add User button
        document.querySelector('.add-btn').addEventListener('click', function() {
            document.getElementById("addUserModal").style.display = "block";
        });

        // Preview image before upload for new user
        document.getElementById('user_profile').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile_preview_new').src = e.target.result;
                    document.getElementById('new_profile_preview').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview image before upload for edit user
        document.getElementById('edit_user_profile').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile_preview').src = e.target.result;
                    document.getElementById('current_profile').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Handle edit form submission
        document.getElementById('editUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('edit_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User updated successfully!');
                    closeEditModal();
                    window.location.reload();
                } else {
                    alert('Error updating user: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating user. Please try again.');
            });
        });

        // Handle add user form submission
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('add_user.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User added successfully!');
                    closeAddModal();
                    window.location.reload();
                } else {
                    alert('Error adding user: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding user. Please try again.');
            });
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const userModal = document.getElementById("userModal");
            const editUserModal = document.getElementById("editUserModal");
            const addUserModal = document.getElementById("addUserModal");
            
            if (event.target === userModal) {
                closeModal();
            }
            if (event.target === editUserModal) {
                closeEditModal();
            }
            if (event.target === addUserModal) {
                closeAddModal();
            }
        }
    </script>
</body>
</html>