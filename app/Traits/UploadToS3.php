<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

trait UploadToS3
{
    /**
     * Uploads files to S3 and returns their paths.
     *
     * @param array $files
     * @param string $directory
     * @return array
     */
    public function uploadFilesToS3(array $files, string $directory): array
    {
        $uploadedPaths = [];

        foreach ($files as $file) {
           
    
   
            // Get the temporary file path
            $tempPath = $file->getPathname();
            
            // Define the final S3 path
            $finalPath = $directory . '/' . $file->getClientOriginalName();

            $fileStream = Storage::disk('s3')->readStream($tempPath);

            // Log the temporary and final paths
            Log::info('Uploading file:', ['tempPath' => $tempPath, 'finalPath' => $finalPath]);

            // Move the file to S3
            Storage::disk('s3')->put($finalPath, stream_get_contents($fileStream));

            // Set the file visibility to public (if needed)
            Storage::disk('s3')->setVisibility($finalPath, 'public');

            // Add the S3 path to the list
            $uploadedPaths[] = $finalPath;

            // Delete the temporary file
            if (Storage::disk('s3')->exists($tempPath)) {
                Storage::disk('s3')->delete($tempPath);
                Log::info('Temporary file deleted:', ['tempPath' => $tempPath]);
            } else {
                Log::error('Temporary file not found:', ['tempPath' => $tempPath]);
            }
        }

        return $uploadedPaths;
    }
}