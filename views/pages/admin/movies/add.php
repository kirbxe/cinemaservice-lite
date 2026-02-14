<?php $view->component('start') ?>
<h1>Add movie page</h1>
<form action="/admin/movies/add" method="post">
    <label for="">Movie's name</label>
    <div>
        <input type="text" name="name">
    </div>
    <ul style="color: red;">
        <li></li>
        <li></li>
        <li></li>
    </ul>
    <button type="submit">Add</button>
</form>
<?php $view->component('end') ?>