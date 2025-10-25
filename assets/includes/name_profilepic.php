    <?php
    try {
        $name_sql = "SELECT `full_name` FROM `user_register_view` WHERE id = ?";

        // 1. ✅ PDO Prepare: Use the PDO connection object ($con)
        $name_stmt = $con->prepare($name_sql);

        // 2. ✅ PDO Execute with Bind: Bind the parameter directly in the execute call 
        // This is the simplest and preferred PDO method.
        $name_stmt->execute([$userId]);

        // 3. ✅ PDO Fetch: Fetch the single row as an associative array
        // Since id is unique, we expect only one row.
        $user_data = $name_stmt->fetch(PDO::FETCH_ASSOC);

        // 4. Extract the name, check if a row was found
        if ($user_data) {
            $full_name = $user_data['full_name'];
        } else {
            $full_name = "Admin Name Not Found"; // Fallback for safety
        }
    } catch (PDOException $e) {
        // Log the error (best practice)
        die("Database Connection or Query Error: " . $e->getMessage());
    }

    ?>


    <div style="font-size: 20px;color:black;margin-left: 30px;"> <?php echo htmlspecialchars($full_name) ?></div>


    <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
        role="button" aria-haspopup="false" aria-expanded="false">
        <div>

        </div>
        <?php include "assets/includes/member-profile-picture.php" ?>
        <!-- <?php echo htmlspecialchars($full_name) ?> -->
        <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" alt="user-image" class="user-avtar" />
        <span>
            <i class="ti ti-settings"></i>
        </span>
    </a>