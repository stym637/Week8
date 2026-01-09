

<?php $__env->startSection('content'); ?>

<form method="POST" action="index.php?page=update&id=<?php echo e($student['id']); ?>">
    Name: <input type="text" name="name" value="<?php echo e($student['name']); ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo e($student['email']); ?>"><br><br>
    Course: <input type="text" name="course" value="<?php echo e($student['course']); ?>"><br><br>
    <button type="submit">Update</button>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Week8\app\views/students/edit.blade.php ENDPATH**/ ?>