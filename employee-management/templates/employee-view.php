<?php
if ( ! isset($employee) ) return;
?>

<div class="wrap">
    <h1>Employee Details</h1>
    <table class="form-table">
        <tr>
            <th>Name</th>
            <td><?php echo esc_html($employee['name']) ? esc_html($employee['name']) : '--'; ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo esc_html($employee['email']) ? esc_html($employee['email']) : '--'; ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?php echo esc_html($employee['phone']) ? esc_html($employee['phone']) : '--'; ?></td>
        </tr>
        <tr>
            <th>Designation</th>
            <td><?php echo esc_html($employee['designation']) ? esc_html($employee['designation']) : '--'; ?></td>
        </tr>
        <tr>
            <th>Image</th>
            <td>
                <?php if ( ! empty($employee['image']) ): ?>
                    <img src="<?php echo esc_url($employee['image']); ?>" width="100" />
                <?php else: ?>
                    --
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>Description</th>
            <td><?php echo esc_html($employee['description']) ? esc_html($employee['description']) : '--'; ?></td>
        </tr>
        <tr>
            <th>ID</th>
            <td><?php echo esc_html($employee['id']); ?></td>
        </tr>
        <tr>
            <th>Employee Created At</th>
            <td><?php echo esc_html($employee['created_at']); ?></td>
        </tr>
        <!-- <tr>
            <th>Employee Updated At</th>
            <td>
                <?php // echo isset($employee['updated_at']) ? esc_html($employee['updated_at']) : '--'; ?>
            </td>
        </tr> -->
    </table>

    <p>
        <a href="<?php echo admin_url('admin.php?page=employees'); ?>" class="button">Back to List</a>
    </p>
</div>
