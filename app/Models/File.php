<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Post;

class File extends Model
{
    static $default = 'default.jpg';
    static $diskName = 'Images'; // declared in config/filesystems.php:60

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
        'post' => ['mp3', 'mp4', 'gif', 'png', 'jpg', 'jpeg'],
    ];

    public static function get(string $type, int $id)
    {
        if (!self::isValidType($type)) {
            return null;
        }

        $fileName = self::getFileName($type, $id);
        if ($fileName && Storage::disk(self::$diskName)->exists('images/' . $type . '/' . $fileName)) {
            return asset('images/' . $type . '/' . $fileName);
        }

        return null;
    }

    public static function isValidType(string $type)
    {
        return array_key_exists($type, self::$systemTypes);
    }

    public static function isValidExtension(string $type, string $extension)
    {
        $allowedExtensions = self::$systemTypes[$type];
        return in_array(strtolower($extension), $allowedExtensions);
    }

    private static function getFileName(string $type, int $id)
    {
        $model = self::getModelInstance($type, $id);
        return $model ? $model->{self::getForeignKeyName($type)} : null;
    }

    private static function getModelInstance(string $type, int $id)
    {
        switch ($type) {
            case 'profile':
                return User::find($id);
            case 'post':
                return Post::find($id);
            default:
                return null;
        }
    }

    private static function getForeignKeyName(string $type)
    {
        switch ($type) {
            case 'profile':
                return 'profilepicture';
            case 'post':
                return 'coverphoto';
            default:
                return null;
        }
    }

    public static function deleteFile(string $type, int $id)
    {
        if (!self::isValidType($type)) {
            return false;
        }

        $model = self::getModelInstance($type, $id);
        if (!$model) {
            return false;
        }

        $fileName = $model->{self::getForeignKeyName($type)};
        if ($fileName && Storage::disk(self::$diskName)->exists('images/' . $type . '/' . $fileName)) {
            Storage::disk(self::$diskName)->delete('images/' . $type . '/' . $fileName);
            $model->{self::getForeignKeyName($type)} = null;
            $model->save();
            return true;
        }

        return false;
    }
}
