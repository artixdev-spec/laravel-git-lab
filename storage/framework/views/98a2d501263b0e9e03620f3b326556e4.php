<?php $__env->startSection('title', 'Новая заявка — ' . config('app.name')); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h1>Отправка заявки</h1>

        <?php if($errors->any()): ?>
            <div class="alert-error">
                <strong>Проверьте корректность заполнения формы:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('submissions.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="field">
                <label for="name">Имя</label>
                <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required>
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required>
            </div>

            <div class="field">
                <label for="topic">Тема</label>
                <input id="topic" name="topic" type="text" value="<?php echo e(old('topic')); ?>" required>
            </div>

            <div class="field">
                <label for="message">Сообщение</label>
                <textarea id="message" name="message" rows="5" required><?php echo e(old('message')); ?></textarea>
            </div>

            <button type="submit">Отправить</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/artem/projects/feedback-portal/resources/views/submissions/create.blade.php ENDPATH**/ ?>