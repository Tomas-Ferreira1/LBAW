<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Post;
use App\Models\File;

class FileController extends Controller
{
    static $diskName = 'Images'; // declared in config/filesystems.php:60

    private static function getFileName(String $type, int $id) {
        $fileName = null;
        switch($type) {
            case 'profile':
                $fileName = User::find($id)->profilepicture; // can be null as well
                break;
            case 'post':
                $fileName = Post::find($id)->coverphoto;
                break;
            default:
                return null;
        }
        return $fileName;
    }

    public static function delete(String $type, int $id) {
        $existingFileName = self::getFileName($type, $id);
        if ($existingFileName) {
            Storage::disk(self::$diskName)->delete('images/' . $type . '/' . $existingFileName);

            switch($type) {
                case 'profile':
                    $user = User::find($id);
                    if ($user) {
                        $user->profilepicture = null;
                        $user->save();
                    }
                    break;
                case 'post':
                    $post = Post::find($id);
                    if ($post) {
                        $post->coverphoto = null;
                        $post->save();
                    }
                    break;
            }
        }
    }

    public function upload(Request $request) {
        // Validation: has file
        if (!$request->hasFile('file')) {
            return redirect()->back()->with('error', 'Error: File not found');
        }

        // Validation: upload type
        if (!File::isValidType($request->type)) {
            return redirect()->back()->with('error', 'Error: Unsupported upload type');
        }

        // Validation: upload extension
        $file = $request->file('file');
        $type = $request->type;
        $extension = $file->extension();
        if (!File::isValidExtension($type, $extension)) {
            return redirect()->back()->with('error', 'Error: Unsupported upload extension');
        }

        // Prevent existing old files
        self::delete($type, $request->id);

        // Generate unique filename
        $fileName = $file->hashName();

        // Validation: model
        $error = null;
        switch($request->type) {
            case 'profile':
                $user = User::findOrFail($request->id);
                $user->profilepicture = $fileName;
                $user->save();
                break;

            case 'post':
                $post = Post::findOrFail($request->id);
                $post->coverphoto = $fileName;
                $post->save();
                break;

            default:
                return redirect()->back()->with('error', 'Error: Unsupported upload object');
        }

        $file->storeAs('images/' . $type, $fileName, self::$diskName);
        return redirect()->back()->with('success', 'Success: upload completed!');
    }
}