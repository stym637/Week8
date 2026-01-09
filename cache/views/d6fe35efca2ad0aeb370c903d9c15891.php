

<?php $__env->startSection('content'); ?>

<a href="index.php?page=create">Add Student</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($student['id']); ?></td>
        <td><?php echo e($student['name']); ?></td>
        <td><?php echo e($student['email']); ?></td>
        <td><?php echo e($student['course']); ?></td>
        <td>
            <a href="index.php?page=edit&id=<?php echo e($student['id']); ?>">Edit</a>
            <a href="index.php?page=delete&id=<?php echo e($student['id']); ?>"
               onclick="return confirm('Delete student?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Week8\app\views/students/index.blade.php ENDPATH**/ ?>