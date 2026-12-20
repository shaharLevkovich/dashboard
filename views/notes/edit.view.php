<?php require base_path('views/partials/head.php') ?>  
        
<?php require base_path('views/partials/nav.php'); ?>

<?php require base_path('views/partials/banner.php'); ?>

<main>
    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <form method="POST" action="/note">
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="id" value="<?= $note['id'] ?>">
            <label for="body">Note</label>
            <div>
                <textarea 
                id="body" 
                name="body" 
                rows="3" 
                ><?= $note['body'] ?></textarea>

                <?php if(isset($errors['body'])) : ?>
                    <p class="text-red-500 text-xs mt-5"><?=  $errors['body'] ?></p>
                <?php endif; ?>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 text-right sm:px-6 flex gap-x-4 justify-end">
                <a href="/notes" class="inline-flex justify-center rounded-md border border-transparent bg-gray-500 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Cancel</a>
                <button type="submit" class="inline-flex justify -center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Update</button>
            </div>
        </form>
    </div>
</main>

 <!-- line 13 in case someone cant save is string in the db because of some violation but want to change it we echo it back-->

 <?php require base_path('views/partials/footer.php') ?>