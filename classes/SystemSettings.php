<?php
if (!class_exists('DBConnection')) {
    require_once('../config.php');
    require_once('DBConnection.php');
}

class SystemSettings extends DBConnection {
    public function __construct() {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    function load_system_info() {
        $sql = "SELECT * FROM system_info";
        $qry = $this->conn->query($sql);
        while ($row = $qry->fetch_assoc()) {
            $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
        }
    }

    function update_system_info() {
        $_SESSION['system_info'] = [];
        $this->load_system_info();
        return true;
    }

    function update_settings_info() {
        $resp = ['msg' => ''];

        // Save system info from POST
        foreach ($_POST as $key => $value) {
            if (!in_array($key, ["content"])) {
                $value = str_replace("'", "&apos;", $value);
                $check = $this->conn->query("SELECT * FROM system_info WHERE meta_field = '{$key}'");
                if ($check->num_rows > 0) {
                    $this->conn->query("UPDATE system_info SET meta_value = '{$value}' WHERE meta_field = '{$key}'");
                } else {
                    $this->conn->query("INSERT INTO system_info (meta_field, meta_value) VALUES ('{$key}', '{$value}')");
                }
            }
        }

        // Save content blocks as HTML files
        if (isset($_POST['content'])) {
            foreach ($_POST['content'] as $k => $v) {
                file_put_contents("../{$k}.html", $v);
            }
        }

        // Upload Logo Image
        if (isset($_FILES['img']) && $_FILES['img']['tmp_name'] != '') {
            $resp['msg'] .= $this->process_image($_FILES['img'], 'logo', 200, 200);
        }

        // Upload Cover Image (e.g., background for login page)
        if (isset($_FILES['cover']) && $_FILES['cover']['tmp_name'] != '') {
            $resp['msg'] .= $this->process_image($_FILES['cover'], 'cover', 1280, 720);
        }

        $this->update_system_info();
        $this->set_flashdata('success', 'System Info Successfully Updated.');

        echo $resp['msg'];
        return true;
    }

    private function process_image($file, $type, $new_width, $new_height) {
        $msg = '';
        $fname = "uploads/{$type}-" . time() . '.png';
        $dir_path = base_app . $fname;
        $upload = $file['tmp_name'];
        $filetype = mime_content_type($upload);
        $allowed = ['image/png', 'image/jpeg'];

        if (!in_array($filetype, $allowed)) {
            $msg .= " Invalid {$type} image file type.";
        } else {
            list($width, $height) = getimagesize($upload);
            $t_image = imagecreatetruecolor($new_width, $new_height);
            imagealphablending($t_image, false);
            imagesavealpha($t_image, true);

            $src_img = ($filetype === 'image/png') ? imagecreatefrompng($upload) : imagecreatefromjpeg($upload);
            imagecopyresampled($t_image, $src_img, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

            if ($src_img) {
                if (is_file($dir_path)) unlink($dir_path);
                imagepng($t_image, $dir_path);
                imagedestroy($src_img);
                imagedestroy($t_image);

                // Update database and remove old image
                $check = $this->conn->query("SELECT * FROM system_info WHERE meta_field = '{$type}'");
                if ($check->num_rows > 0) {
                    $old = $_SESSION['system_info'][$type] ?? null;
                    if ($old && is_file(base_app . $old)) unlink(base_app . $old);
                    $this->conn->query("UPDATE system_info SET meta_value = '{$fname}' WHERE meta_field = '{$type}'");
                } else {
                    $this->conn->query("INSERT INTO system_info (meta_field, meta_value) VALUES ('{$type}', '{$fname}')");
                }
                $_SESSION['system_info'][$type] = $fname;
            } else {
                $msg .= " Failed to process {$type} image.";
            }
        }
        return $msg;
    }

    function set_flashdata($flash = '', $value = '') {
        if (!empty($flash) && !empty($value)) {
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    function chk_flashdata($flash = '') {
        return isset($_SESSION['flashdata'][$flash]);
    }

    function flashdata($flash = '') {
        if (!empty($flash) && isset($_SESSION['flashdata'][$flash])) {
            $_tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata'][$flash]);
            return $_tmp;
        }
        return false;
    }

    function sess_des() {
        unset($_SESSION['userdata']);
        return true;
    }

    function info($field = '') {
        return $_SESSION['system_info'][$field] ?? false;
    }

    function set_info($field = '', $value = '') {
        if (!empty($field) && !empty($value)) {
            $_SESSION['system_info'][$field] = $value;
        }
    }

    function set_userdata($field = '', $value = '') {
        if (!empty($field) && !empty($value)) {
            $_SESSION['userdata'][$field] = $value;
        }
    }

    function userdata($field = '') {
        return $_SESSION['userdata'][$field] ?? null;
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();

$action = $_GET['f'] ?? 'none';
$sysset = new SystemSettings();

switch (strtolower($action)) {
    case 'update_settings':
        echo $sysset->update_settings_info();
        break;
    default:
        break;
}
?>
