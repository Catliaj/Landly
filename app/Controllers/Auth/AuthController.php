<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\SellerVerificationModel;

class AuthController extends BaseController
{
    public function login(): ResponseInterface
    {
        $userModel = new UserModel();
        $sellerModel = new SellerVerificationModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // 1️⃣ Check if user exists
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return $this->response->setJSON([
                'message' => 'Invalid email or password'
            ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // Block suspended/inactive accounts before password verification.
        if ((int) ($user['is_active'] ?? 0) === 0) {
            return $this->response->setJSON([
                'message' => 'Your account is suspended. Please email support to appeal this action.'
            ])->setStatusCode(ResponseInterface::HTTP_LOCKED);
        }

        // 2️⃣ Verify password
        if (!password_verify($password, $user['password'])) {
            return $this->response->setJSON([
                'message' => 'Invalid email or password'
            ])->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        }

        // 3️⃣ Seller verification check (allow login for pending/unverified accounts; restrict posting in Seller portal)
        $sellerVerified = null;
        $verificationStatus = 'verified';

        if (strpos((string) ($user['roles'] ?? ''), 'seller') !== false) {
            $verifiedCount = $sellerModel
                ->where('seller_id', $user['user_id'])
                ->where('is_verified', 1)
                ->countAllResults();
            $totalDocs = $sellerModel
                ->where('seller_id', $user['user_id'])
                ->countAllResults();

            $sellerVerified = $verifiedCount > 0;
            if ($sellerVerified) {
                $verificationStatus = 'verified';
            } elseif ($totalDocs > 0) {
                $verificationStatus = 'pending';
            } else {
                $verificationStatus = 'unverified';
            }
        }

        // 4️⃣ Set session data
        $sessionData = [
            'user_id' => $user['user_id'],
            'email' => $user['email'],
            'roles' => $user['roles'],
            'seller_verified' => $sellerVerified,
            'verification_status' => $verificationStatus,
            'logged_in' => true,
        ];
        session()->set($sessionData);

        // 5️⃣ Update last login timestamp
        $userModel->update($user['user_id'], ['last_login' => date('Y-m-d H:i:s')]);

        // 6️⃣ Return to view dashboard depends on role based with success message
        return $this->redirectToDashboard($user['roles']);


       
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('/'));
    }

    private function redirectToDashboard($roles)
    {
        if (strpos($roles, 'seller') !== false) {
            return redirect()->to('/seller/dashboard');
        } elseif (strpos($roles, 'buyer') !== false) {
            return redirect()->to('/buyer/dashboard');
        } elseif (strpos($roles, 'admin') !== false) {
            return redirect()->to('/admin/dashboard');
        }
        else {
            return redirect()->to('/');
        }
    }
}