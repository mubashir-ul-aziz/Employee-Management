<?php
$is_edit = isset($employee);
// print_r($employee);
?>
<div class="wrap">
    <h1><?php echo $is_edit ? 'Edit Employee' : 'Add Employee'; ?></h1>

    <?php if ( isset($_GET['success']) ) : ?>
        <div class="notice notice-success">
            <p>Employee saved successfully!</p>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
        
        <?php
            $action = $is_edit ? 'update_employee' : 'save_employee';
            wp_nonce_field( $action );
        ?>

        <input type="hidden" name="action" value="<?php echo $is_edit ? 'update_employee' : 'save_employee'; ?>">
        <?php if ( $is_edit ) : ?>
            <input type="hidden" name="id" value="<?php echo esc_attr($employee['id']); ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th>Name</th>
                <td><input type="text" name="name" value="<?php echo esc_attr($employee['name'] ?? ''); ?>" required></td>
            </tr>

            <tr>
                <th><label>Image</label></th>
                <td>
                    <input type="text" name="image" id="employee_image" value="<?php echo esc_attr($employee['image'] ?? ''); ?>" />
                    <button type="button" class="button" id="upload_image">Upload</button>
                </td>
            </tr>

            <tr>
                <th>Email</th>
                <td><input type="email" name="email" value="<?php echo esc_attr($employee['email'] ?? ''); ?>" required></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><input type="text" name="phone" value="<?php echo esc_attr($employee['phone'] ?? ''); ?>"></td>
            </tr>

            <tr>
                <th>Designation</th>
                <td><input type="text" name="designation" value="<?php echo esc_attr($employee['designation'] ?? ''); ?>"></td>
            </tr>

            <tr>
                <th><label>Description</label></th>
                <td>
                    <textarea name="description" rows="8" cols="50"><?php echo esc_textarea($employee['description'] ?? ''); ?></textarea>
                </td>
            </tr>

        </table>

        <?php submit_button( $is_edit ? 'Update Employee' : 'Save Employee' ); ?>

    </form>
</div>
