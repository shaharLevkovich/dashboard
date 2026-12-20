<?php require base_path('views/partials/head.php') ?>  
        
<?php require base_path('views/partials/nav.php'); ?>

<?php require base_path('views/partials/banner.php'); ?>

<main>
    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <form method="POST" action="/notes">
            <label for="body">Note</label>
            <div>
                <textarea id="body" name="body" rows="3" ><?= $_POST['body']?? '' ?></textarea>

                <?php if(isset($errors['body'])) : ?>
                    <p class="text-red-500 text-xs mt-5"><?=  $errors['body'] ?></p>
                <?php endif; ?>
            </div>
            
            <p>
                <button type="submit">Create</button>
            </p>
        </form>
    </div>
</main>

 <!-- line 13 in case someone cant save is string in the db because of some violation but want to change it we echo it back-->

 <?php require base_path('views/partials/footer.php') ?>