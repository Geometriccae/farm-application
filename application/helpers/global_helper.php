<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
if (!function_exists('check_null')) {
    function check_null($rows)
    {
        $result = [];
        foreach ($rows as $key => $row) {
            $result[$key] = ($row !== NULL && $row !== "") ? $row : 'NA';
        }
        return $result;
    }
}
if (!function_exists('date_conversion')) {
    function date_conversion($date)
    {
        if ($date !== '' && $date !== NULL) {
            $input = strtotime($date);
            $date = date('d-m-Y', $input);
        }
        return $date;
    }
}
if (!function_exists('get_finane_year')) {
    function get_finane_year()
    {
        $year = (date('m') > 3)
            ? $year = date('Y') . "-" . date('Y', strtotime('+1 year'))
            : $year = date('Y', strtotime('-1 year')) . "-" . date('Y');
        return $year;
    }
}
if (!function_exists('get_user_unicode')) {
    function get_user_unicode($table, $id, $prefix = "", $others = "")
    {
        $unicode = "";
        $year = date('Y'); // Get the current year
        switch ($table) {
            case 'employees':
                // $unicode = "EMP-" . str_pad($id, 3, '0', STR_PAD_LEFT); // EMP-001
                $unicode = $prefix . "-" . str_pad($id, 3, '0', STR_PAD_LEFT);
                break;
            case 'vendors':
                $unicode = "VEND-" . str_pad($id, 3, '0', STR_PAD_LEFT); // VEND-001
                break;
            case 'buyer_details':
                $year = date('Y'); // Add year context
                $unicode = "BUY-" . str_pad($id, 4, '0', STR_PAD_LEFT); // BUY-002
                break;
            case 'expenses':
                $unicode = "EXP-" . str_pad($id, 4, '0', STR_PAD_LEFT); // EXP-0001
                break;
            // case 'sales_records':
            //     $unicode = "SALE-" . str_pad($id, 4, '0', STR_PAD_LEFT); // SALE-0001
            //     break;
            case 'sales_records':
                // Format: 2025/0001
                $unicode = $year . "/" . str_pad($id, 4, '0', STR_PAD_LEFT);
                break;
            case 'yield_records':
                $unicode = "YLD-" . str_pad($id, 4, '0', STR_PAD_LEFT); // YLD-0001
                break;
            default:
                $unicode = $id; // Default to ID if table not matched
                break;
        }
        return $unicode;
    }
}

if (!function_exists('generate_html')) {
    function generate_html($form_fields, $data)
    {
        $html = "";
        if (!empty($form_fields)) {
            foreach ($form_fields as $key => $forms) {
                $html .= '<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><h6>' . $key . '</h6></div>';
                foreach ($forms as $form_name => $form) {
                    $html .= '<div class="' . $form['class'] . ' col-md-6 col-sm-12">';
                    $html .= '<label for="" class="form-label">' . $form_name . '</label>';
                    $html .= generate_input($form['input'], $data);
                    $html .= '</div>';
                }
                $html .= '<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><div class="border-top"></div></div>';
            }
        }
        return $html;
    }
}
if (!function_exists('generate_input')) {
    function generate_input($input, $data)
    {
        $tag_html = "";
        $required = ($input['required']) ? "required" : "";
        if (!empty($input)) {
            switch ($input['tag']) {
                case 'input':
                    $value = ($data['page_type'] == 'edit') ? $data['row'][$input['name']] : "";
                    $tag_html = '<input type="' . $input['type'] . '" name="' . $input['name'] . '" class="form-control ' . $input['class'] . '" placeholder="' . $input['placeholder'] . '" ' . $required . ' value="' . $value . '">';
                    break;
                default:
                    # code...
                    break;
            }
        }
        return $tag_html;
    }
}

if (!function_exists('display_value')) {
    function display_value($value, $type = "string", $float = true)
    {
        $output = "";
        if ($type == "currency") {
            $value = (is_numeric($value) && $value !== null) ? $value : 0;
            $fmt = new NumberFormatter($locale = 'en_IN', NumberFormatter::CURRENCY);
            $fmt->setTextAttribute(\NumberFormatter::CURRENCY_CODE, 'INR');
            if (!$float)
                $fmt->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, 0);
            $output = $fmt->format($value);
        } else if ($type == "number") {
            $value = (is_numeric($value) && $value !== null) ? $value : 0;
            $fmt = new NumberFormatter($locale = 'en_IN', NumberFormatter::DECIMAL);
            $fmt->setTextAttribute(\NumberFormatter::CURRENCY_CODE, 'INR');
            if (!$float)
                $fmt->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, 0);
            $output = $fmt->format($value);
        } else if ($type == "date" && $value !== '' && $value !== NULL) {
            $input = strtotime($value);
            $output = date('d-m-Y', $input);
        } else {
            $output = ($value !== null) ? $value : "NA";
        }
        return $output;
    }
}


if (!function_exists('check_empty')) {
    function check_empty($data)
    {
        return ($data === NULL || $data === '') ? false : true;
    }
}

if (!function_exists('calculate_gst')) {
    function calculate_gst($amount, $data = '')
    {
        $cgst_amount = 0;
        $sgst_amount = 0;
        $total_gst_amount = 0;
        if ($amount > 0) {
            $cgst_amount = $sgst_amount = ($amount * 9) / 100;
            $total_gst_amount = ($cgst_amount + $sgst_amount);
        }

        if ($data == 'total') {
            return $data = $total_gst_amount;
        } else {
            return $data = ['cgst' => $cgst_amount, 'sgst' => $sgst_amount, 'total_gst' => $total_gst_amount];
        }



    }
}




// TODO - need to add finacial year in db for all table
// TODO - For ajax data need to create simple method with column names
