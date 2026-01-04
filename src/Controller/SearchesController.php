<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Controller\Controller;

/**
 * Searches Controller
 *
 * @property \App\Model\Table\SearchesTable $Searches
 */
class SearchesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $searches = $this->paginate($this->Searches);

        $this->set(compact('searches'));
        $this->set('_serialize', ['searches']);
    }

    /**
     * View method
     *
     * @param string|null $id Search id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $search = $this->Searches->get($id, [
            'contain' => []
        ]);

        $this->set('search', $search);
        $this->set('_serialize', ['search']);
    }
    
    public function getSearche($id = null)
    {
    	$share = (new SharesController())->getByDescription($id);
    	$panels = (new PanelsController())->getByDescription($id);
    	$users = (new UsersController())->getByNameReturn($id);
    	$pages = (new PagesController())->getByNameReturn($id);
    	
    	$searches = array();
    	foreach ($share as $item){
    		$searchTemp = array();
    		
    		$searchTemp["type"] = "share";
    		$searchTemp["id"] = $item->id;
    		$searchTemp["description"] = $item->description;
    		$subCategory = (new SubCategoriesController())->viewReturn($item->subCategory_id);
    		$category = (new CategoriesController())->viewReturn($subCategory->category_id);
    		
    		$searchTemp["category"] = $category->name;
    		$searchTemp["subCategory"] = $subCategory->name;
    		
    		$searches[] = $searchTemp;
    	}
    	
    	foreach ($panels as $item){
    		$searchTemp = array();
    		$searchTemp["type"] = "panel";
    		$searchTemp["id"] = $item->id;
    		$searchTemp["title"] = $item->title;
    		$searchTemp["description"] = $item->description;
    		$searchTemp["perfilPath"] = $item->path_cover;
    		
    		$searches[] = $searchTemp;
    	}
    	
    	foreach ($users as $item){
    		$searchTemp = array();
    		$searchTemp["type"] = "user";
    		$searchTemp["name"] = $item->name;
    		
    		$pageTemp = (new PagesController())->getByUserIdReturn($item->id);
    		foreach ($pageTemp as $itemTemp){
    			if($itemTemp->name == "Default"){
    			    $searchTemp["perfilPath"] = $itemTemp->photo_patch;
                    $searchTemp["textpage"] = $itemTemp->textpage;
    				$searchTemp["id"] = $itemTemp->id;
    			}
    		}
            
    		$searches[] = $searchTemp;
    	}
    	
    	foreach ($pages as $item){
    		if($item->name != "Default"){
	    		$searchTemp = array();
	    		$searchTemp["type"] = "page";
	    		$searchTemp["id"] = $item->id;
	    		$searchTemp["name"] = $item->name;
	    		$searchTemp["perfilPath"] = $item->perfilPath;
                $searchTemp["textpage"] = $item->textpage;
	    		$searches[] = $searchTemp;
    		}
    	}
    	
    	$this->set('searches', $searches);
    	$this->set('_serialize', ['searches']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $search = $this->Searches->newEntity();
        if ($this->request->is('post')) {
            $search = $this->Searches->patchEntity($search, $this->request->getData());
            if ($this->Searches->save($search)) {
                $this->Flash->success(__('The search has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The search could not be saved. Please, try again.'));
        }
        $this->set(compact('search'));
        $this->set('_serialize', ['search']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Search id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $search = $this->Searches->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $search = $this->Searches->patchEntity($search, $this->request->getData());
            if ($this->Searches->save($search)) {
                $this->Flash->success(__('The search has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The search could not be saved. Please, try again.'));
        }
        $this->set(compact('search'));
        $this->set('_serialize', ['search']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Search id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $search = $this->Searches->get($id);
        if ($this->Searches->delete($search)) {
            $this->Flash->success(__('The search has been deleted.'));
        } else {
            $this->Flash->error(__('The search could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
