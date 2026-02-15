<?php
defined('ABSPATH') || exit;
global $custom_style_notices;
?>
<h1>استایل سفارسی رادمان</h1>

<form action="" method="POST">
<?php if($custom_style_notices):?>
    <div class="notice notice-<?php echo $custom_style_notices['type'];?>">
        <p>
            <?php echo $custom_style_notices['message'];?>
        </p>
    </div>
<?php endif; ?>

<table class="form-table">
    <tbody>
        <tr>
        <th scope="row">
        <label for="custom-style">استایل سفارشی</label>
        </th>
        <td>
            <textarea class="large-text code" name="custom-style" id="custom-style" cols="10" rows="30" placeholder="استایل سفارشی شما..."><?php echo $customStyle; ?></textarea>
        </td>
        </tr>

        <tr>
        <th scope="row">
        <label for="custom-script">اسکریپت سفارشی</label>
        </th>
        <td>
            <textarea class="large-text code" name="custom-script" id="custom-script" cols="10" rows="30" placeholder="اسکریپت سفارشی شما..."><?php echo $customScript; ?></textarea>
        </td>
        </tr> 
    </tbody>
</table>

<p class="submit">
    <button class="butten butten-primery">ذخیره تغییرات</button>
</p>
</form>