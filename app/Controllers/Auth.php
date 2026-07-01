<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use Google\Client as Google_Client;
use Google\Service\Oauth2 as Google_Service_Oauth2;

class Auth extends BaseController
{
    protected $googleClient;

    public function __construct()
    {
        $this->googleClient = new Google_Client();
        $this->googleClient->setClientId(env('GOOGLE_CLIENT_ID'));
        $this->googleClient->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $this->googleClient->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $this->googleClient->addScope("email");
        $this->googleClient->addScope("profile");
    }

    public function googleLogin()
    {
        $authUrl = $this->googleClient->createAuthUrl();
        return redirect()->to($authUrl);
    }

    public function googleCallback()
    {
        $code = $this->request->getVar('code');
        if (isset($code)) {
            $token = $this->googleClient->fetchAccessTokenWithAuthCode($code);
            
            if (!isset($token['error'])) {
                $this->googleClient->setAccessToken($token['access_token']);
                
                $googleService = new Google_Service_Oauth2($this->googleClient);
                $userData = $googleService->userinfo->get();

                $customerModel = new CustomerModel();
                $customer = $customerModel->where('google_id', $userData->id)->first();

                if (!$customer) {
                    // Check if email exists
                    $customer = $customerModel->where('email', $userData->email)->first();
                    if ($customer) {
                        // Update existing with google_id
                        $customerModel->update($customer['id'], [
                            'google_id' => $userData->id,
                            'avatar'    => $userData->picture
                        ]);
                    } else {
                        // Create new
                        $insertData = [
                            'google_id' => $userData->id,
                            'name'      => $userData->name,
                            'email'     => $userData->email,
                            'avatar'    => $userData->picture
                        ];
                        $customerId = $customerModel->insert($insertData);
                        $customer = $customerModel->find($customerId);
                    }
                }

                // Set session
                session()->set([
                    'customer_id'    => $customer['id'],
                    'customer_name'  => $customer['name'],
                    'customer_email' => $customer['email'],
                    'customer_avatar'=> $customer['avatar'],
                ]);

                return redirect()->to('/')->with('success', 'Berhasil login dengan Google.');
            }
        }
        
        return redirect()->to('/')->with('error', 'Login Google dibatalkan atau gagal.');
    }

    public function logout()
    {
        session()->remove(['customer_id', 'customer_name', 'customer_email', 'customer_avatar']);
        return redirect()->to('/')->with('success', 'Berhasil logout.');
    }
}
