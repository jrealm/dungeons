<?php //>

use dungeons\utility\Func;

return new class() {

    public function validate($value, $options) {
        return Func::is_tw_tax_id($value);
    }

};
