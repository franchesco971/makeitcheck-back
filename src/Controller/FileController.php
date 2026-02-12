<?php

namespace App\Controller;

use App\Entity\File;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FileController extends AbstractController
{
    /**
     * @Route("/file", name="file_upload")
     */
    public function uploadFileAction(Request $request, EntityManagerInterface $em): Response
    {
        $files = $request->files->all();
        $userId = $request->request->get('userId');
        $fileType = $request->request->get('fileType');     
        // $em =  $this->getDoctrine()->getManager(); 
        $user = $em->getRepository(User::class)->find($userId); 
        $userFiles = [];
        
        foreach ($files as $uploadedFile) {

            $fileName = $this->generateUniqueFileName().'.'.$uploadedFile->getClientOriginalExtension();

            $file = new File();
            $file->setName($fileName);
            $file->setOriginalName($uploadedFile->getClientOriginalName());
            $file->setExtension($uploadedFile->getClientOriginalExtension());
            $file->setSize($uploadedFile->getSize());
            $file->setFileType($fileType);
            $file->setUser($user);

            // var_dump($file);die;

            try {
                $uploadedFile->move(
                    $this->getParameter('file_directory'),
                    $fileName
                );
            } catch (\Exception $e) {
                return new Response('Upload error :'.$e->getMessage(), 500);
            }

            $em->persist($file);
            $userFiles[] = $file;
        }
        $em->flush();

        return new Response(json_encode($userFiles), 200);
    }

    private function generateUniqueFileName()
    {
        return md5(uniqid());
    }

    // public function deleteFiles(Request $request) 
    // {        
    //     $files = json_decode($request->request->get('filesToDelete'));
    //     $directory = $this->getParameter('file_directory');
    //     $em =  $this->getDoctrine()->getManager(); 

    //     foreach ($files as $file) {
    //         $productFile = $em->getRepository(File::class)->find($file->id);
    //         if ($productFile) {
    //             $em->remove($productFile);
    //             unlink($directory."/".$file->name);
    //         }            
    //     }

    //     try {
    //         $em->flush();
    //     } catch (\Exception $e) {
    //         return new Response('deleteFiles error', 500);
    //     }

    //     return new Response(json_encode(''), 200);
    // }
}
