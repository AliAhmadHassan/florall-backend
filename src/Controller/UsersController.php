<?php
namespace App\Controller;

use Cake\Mailer\Email;
use Cake\Core\Exception\Exception;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 * @property \App\Model\Table\PagesTable $Pages
 */
class UsersController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['UsersOrigem']
        ];
        $users = $this->paginate($this->Users);

        $this->set(compact('users'));
        $this->set('_serialize', ['users']);
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => ['UsersOrigem', 'Pages']
        ]);

        $this->set('user', $user);
        $this->set('_serialize', ['user']);
    }
    

    
    public function getByName($name = null)
    {
    	$users= $this->Users->find("all",array('conditions' =>
    			array('name LIKE'=>"$name%")));
    	
    	$this->set(compact('users'));
    	$this->set('_serialize', ['users']);
    }
    
    public function getByNameReturn($name = null)
    {
    	$users= $this->Users->find("all",array('conditions' =>
    			array('name LIKE'=>"$name%")));
    	
    	return $users;
    }
    
    public function getById($id = null)
    {
        $user = $this->Users->get($id);
        if($this->returnAPI){
            $this->set('user', $user);
            $this->set('_serialize', ['user']);
        }else{
            return $user;
        }
        
    }
        
    public function getById_Entity($id = null)
    {
        $user = $this->Users->get($id);
        
            return $user;
        
    }
    
    public function getByEMail($email)
    {
    	$user= $this->Users->find("all", array('conditions' =>
    			['email LIKE'=>"$email%"]))->first();
    	
    	$this->set('user', $user);
    	$this->set('_serialize', ['user']);
    }
    
    public function RecoveryPassword($id)
    {
    	
    	$user = $this->Users->find('all', array(
    			'conditions' =>
    			['email' =>$id]))->first();
    	
    	
    	$cod = rand(100000, 999999);
    	
    	$email = new Email('default');
    	
    	$email->setFrom('teste@byteanalysis.com.br');
    	$email->setTo($user->email);
    	$email->setSubject('Recovery Password');
    	$email->send('Cod:'.$cod);
    	
    	$HttpJsonResult= array();
    	$HttpJsonResult['status'] = 1;
    	$HttpJsonResult['msg'] = 'E-Mail enviado.';
    	$HttpJsonResult['pk'] = $cod;
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    public function login($userName = null, $password = null)
    {
    	$HttpJsonResult= array();
    	$user = $this->Users->find("all", array('conditions' => array('username'=> $userName,'password' => $password)));
    	
    	if($user->count() == 0)
    	{
    		$HttpJsonResult['status'] = 0;
    		$HttpJsonResult['msg'] = 'Usuario ou senha invalida.';
    		$HttpJsonResult['pk'] = 0;
    	}
    	else
    	{
    		$better_token = md5(uniqid(rand(), true));
    		
    		$HttpJsonResult['status'] = 1;
    		$HttpJsonResult['msg'] = $better_token;
    		$HttpJsonResult['pk'] = $user->first()->id;
    	}
    	   			
    			
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
            	
            	$pagesController= new PagesController();
            	$pagesController->addWithUserId($user->id);
				
            	if($this->returnAPI){
            	    
            		$this->sucesso= true;
            		$this->idPK = $user->id;
        		            		
        		    $email = new Email('default');
        		    
        		    $email->setFrom('florall@aumsistemas.com.br');
        		    $email->setTo($user->email);
        		    $email->setSubject('Comunidade FlorAll - Parabéns');
        		    $email->send('Parabéns por ingressar na comunidade Flor-All.com');
            		    
            		return;
            	}
            	else{
                	$this->Flash->success(__('The user has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The user could not be saved. Please, try again.'));
            }
        }
        $usersOrigem = $this->Users->UsersOrigem->find('list', ['limit' => 200]);
        $this->set(compact('user', 'usersOrigem'));
        $this->set('_serialize', ['user']);
    }



    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
    	$res = array();
        $user = $this->Users->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $user->id;
            		return;
            	}
            	else{
            		$this->Flash->success(__('The user has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The user could not be saved. Please, try again.'));
            }
        }
        $usersOrigem = $this->Users->UsersOrigem->find('list', ['limit' => 200]);
        $this->set(compact('user', 'usersOrigem'));
        $this->set('_serialize', ['user']);
    }
    
    /**
     * save method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function save()
    {
    	$HttpJsonResult = array();
    	if ($this->request->is(['patch', 'post', 'put'])) {
    		$id = $this->request->getData()['id'];
    		
    		if($id> 0){
    			$this->edit($id);
    		}
    		else{
    		    
    		    if($this->request->getData()['usersOrigem_id'] == 2){
    		        $temp = $this->Users->find("all", array('conditions' =>
    		            ['email'=>$this->request->getData()['email'],
    		                'password'=>$this->request->getData()['password']
    		            ]))->first();
    		        
    		            if($temp != null){
    		                $HttpJsonResult['status'] = 1;
    		                $HttpJsonResult['msg'] = 'The user had saved.';
    		                $HttpJsonResult['pk'] = $temp->id;
    		                $this->set(compact('HttpJsonResult'));
    		                $this->set('_serialize', ['HttpJsonResult']);
    		                return;    		                
    		            }
    		    }
    		    
    		    
    		    
    			$this->add();
    		}
    		
    		if($this->sucesso == true){
    			$HttpJsonResult['status'] = 1;
    			$HttpJsonResult['msg'] = 'The user has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The user could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    public function alterPassword($email=null, $password=null)
    {
    	$user = $this->Users->find('all', array(
    			'conditions' =>
    			['email' =>$email]))->first();
    	
    	$user->password = $password;
    	
    	$HttpJsonResult = array();
    	if ($this->request->is(['patch', 'post', 'put'])) {
    		$id = $this->request->getData()['id'];
    		
    		if($id> 0){
    			$this->edit($id);
    		}
    		else{
    			$this->add();
    		}
    		
    		if($this->sucesso == true){
    			$HttpJsonResult['status'] = 1;
    			$HttpJsonResult['msg'] = 'The user has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The user could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    public function disable($id = null)
    {
    	$HttpJsonResult= array();
    	$user = $this->Users->get($id, [
    			'contain' => []
    	]);
    	
    		$user->active = false;
    		if ($this->Users->save($user)) {
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'Usuario Desativado com sucesso';
    			$HttpJsonResult['pk'] = $id;
    		}
			else 
			{
				$HttpJsonResult['status'] = 0;
				$HttpJsonResult['msg'] = 'Erro ao desativar usuario.';
				$HttpJsonResult['pk'] = 0;
			}
    	
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }
    
    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
