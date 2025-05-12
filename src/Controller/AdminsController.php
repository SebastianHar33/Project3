<?php
//namespace App\Controller;
//
//use App\Controller\AppController;
//use Cake\Datasource\Exception\RecordNotFoundException;
//
//class AdminsController extends AppController
//{
//    public function initialize(): void
//    {
//        
//        $this->viewBuilder()->disableAutoLayout();
//        parent::initialize();
//
//        
//        $this->loadComponent('Flash');
//    }
//
//
//    public function login()
//    {
//
//        if ($this->request->is('post')) {
//            $username = $this->request->getData('username');
//            $password = $this->request->getData('password');
//
//            try {
//                //
//                $admin = $this->Admins->find()
//                    ->where(['username' => $username, 'active' => 1])
//                    ->firstOrFail();
//               
//                if (password_verify($password, $admin->password)) {
//
//                   
//                    $this->getRequest()->getSession()->write('Admin.id', $admin->id);
//                    $this->getRequest()->getSession()->write('Admin.username', $admin->username);
//                    $this->getRequest()->getSession()->write('Admin.full_name', $admin->full_name);
//                    $this->getRequest()->getSession()->write('Admin.email', $admin->email);
//                    $this->getRequest()->getSession()->write('Admin.login_time', time());
//
//                    $this->Flash->success('Login successful.');
//                    return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
//
//                } else {
//                    $this->Flash->error('Invalid username or password.');
//                }
//            } catch (RecordNotFoundException $e) {
//                $this->Flash->error('Invalid username or password.');
//                sleep(1);
//            }
//        }
//    }
//
//    public function logout()
//    {
//      
//        $this->getRequest()->getSession()->delete('Admin');
//
//        $this->Flash->success('You have been logged out.');
//        return $this->redirect(['action' => 'login']);
//    }
//}
