/**
 * Plgin Name: Radman Login Extra input
 */


function radman_file_1(){
    <?php
    <form name="loginform" id="loginform" action="https://atefeheskandari.ir/wp-login.php" method="post">
        <p>
            <label for="one_field">نام فیلد سفارشی</label>
            <input type="text" name="log" id="one_field"  value="" size="20" required="required">
        </p>
 
    </form>
    ?>
}


function radman_file_2(){
    <?php
    <form name="loginform" id="loginform" action="https://atefeheskandari.ir/wp-login.php" method="post">
        <p>
            <label for="two_field">نام فیلد سفارشی</label>
            <input type="text" name="log" id="two_field"  value="" size="20" required="required">
        </p>
 
    </form>
    ?>
}


add_action('login_form','radman_file_1', 1)
add_action('login_form','radman_file_2', 2)