<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Cities Controller
 *
 * @property \App\Model\Table\CitiesTable $Cities
 */
class CitiesController extends AppController
{
	
	/**
	 * Index method
	 *
	 * @return \Cake\Network\Response|null
	 */
	public function index()
	{
		$this->paginate = [
				'contain' => ['States']
		];
		$cities = $this->paginate($this->Cities);
		
		$this->set(compact('cities'));
		$this->set('_serialize', ['cities']);
	}
	
	/**
	 * View method
	 *
	 * @param string|null $id City id.
	 * @return \Cake\Network\Response|null
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function view($id = null)
	{
		$city = $this->Cities->get($id,
				['contain' => ['States']]);
	
		if($this->returnAPI){
			$this->set('cities', $city);
			$this->set('_serialize', ['cities']);
			
			return $city;
		}
		else 
		{
			$this->set('city', $city);
			$this->set('_serialize', ['city']);
		}
		
	}
	
	public function getByName($stateId = null, $name = null)
	{
		$cities = $this->Cities->find("all",array('conditions' =>
				array('name LIKE'=>"$name%", 'state_Id' => $stateId)));
		
		$this->set(compact('cities'));
		$this->set('_serialize', ['cities']);
	}
	
	/**
	 * View method
	 *
	 * @param string|null $id getByStateId id.
	 * @return \Cake\Network\Response|null
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function getByStateId($id = null)
	{
		$cities= $this->Cities->find("all", ['conditions' => ['state_id' => $id]]);
		
		$this->set(compact('cities'));
		$this->set('_serialize', ['cities']);
	}
	
	/**
	 * Add method
	 *
	 * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
	 */
	public function add()
	{
		$city = $this->Cities->newEntity();
		if ($this->request->is('post')) {
			$city = $this->Cities->patchEntity($city, $this->request->getData());
			if ($this->Cities->save($city)) {
				$this->Flash->success(__('The city has been saved.'));
				
				return $this->redirect(['action' => 'index']);
			}
			$this->Flash->error(__('The city could not be saved. Please, try again.'));
		}
		$states = $this->Cities->States->find('list', ['limit' => 200]);
		$this->set(compact('city', 'states'));
		$this->set('_serialize', ['city']);
	}
	
	/**
	 * Edit method
	 *
	 * @param string|null $id City id.
	 * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
	 * @throws \Cake\Network\Exception\NotFoundException When record not found.
	 */
	public function edit($id = null)
	{
		$city = $this->Cities->get($id, [
				'contain' => []
		]);
		if ($this->request->is(['patch', 'post', 'put'])) {
			$city = $this->Cities->patchEntity($city, $this->request->getData());
			if ($this->Cities->save($city)) {
				$this->Flash->success(__('The city has been saved.'));
				
				return $this->redirect(['action' => 'index']);
			}
			$this->Flash->error(__('The city could not be saved. Please, try again.'));
		}
		$states = $this->Cities->States->find('list', ['limit' => 200]);
		$this->set(compact('city', 'states'));
		$this->set('_serialize', ['city']);
	}
	
	/**
	 * Delete method
	 *
	 * @param string|null $id City id.
	 * @return \Cake\Network\Response|null Redirects to index.
	 * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
	 */
	public function delete($id = null)
	{
		$this->request->allowMethod(['post', 'delete']);
		$city = $this->Cities->get($id);
		if ($this->Cities->delete($city)) {
			$this->Flash->success(__('The city has been deleted.'));
		} else {
			$this->Flash->error(__('The city could not be deleted. Please, try again.'));
		}
		
		return $this->redirect(['action' => 'index']);
	}
}
