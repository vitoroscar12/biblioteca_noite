<?php

use Illuminate\Http\Request;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Route;
use App\Models\Author;
use App\Models\Book;


// TODO: Implementar suas rotas aqui

/*
 * 📋 Rotas esperadas após implementação:
 * 
 * Autores:
 * GET    /authors              - Listar autores (index)
 * POST   /authors              - Criar autor (store) 
 * GET    /authors/{id}         - Buscar autor (show)
 * PUT    /authors/{id}         - Atualizar autor (update)
 * DELETE /authors/{id}         - Excluir autor (destroy)
 * GET    /authors/{id}/books   - Livros do autor (books)
 * 
 * Livros:
 * GET    /books                - Listar livros (index)
 * POST   /books                - Criar livro (store)
 * GET    /books/{id}           - Buscar livro (show) 
 * PUT    /books/{id}           - Atualizar livro (update)
 * DELETE /books/{id}           - Excluir livro (destroy)
 */

 route::get('/authors' , function(){
    return Author::all();
 });

 route::post('/authors', function(StoreAuthorRequest  $req){
    $data = $req->validated();
    $author = new Author();
    $author->nome = $data['nome'];
    $author->bio = $data['bio'];
    $author->save();
    return response()->json($author,201);

 });

 route::get('/authors/{id}' , function($id){
    return Author::findOrFail($id);
 });

 route::match(['put','patch'],'/authors/{id}' , function(UpdateAuthorRequest $req,$id){
    $author = Author::findorFail($id);

    if(!$author){
        return response()->json(null,404);
    }

    

    $data = $req->validated();

    if(array_key_exists('nome',$data)) $author->nome = $data['nome'];
    if(array_key_exists('bio',$data)) $author->bio = $data['bio'];
    $author->save();
    return response()->json($author);
 });

 route::delete('/authors/{id}',function($id){
    $author = Author::findorFail($id);

    if(!$author){
        return response()->json(null,404);
    }

    if ($author->books()->exists()) {
    return response()->json([
        'message' => 'Não é possível excluir o autor. Existem livros vinculados a ele.'
    ], 409); 
    }

    $author->delete();
    return response()->noContent();
 });

 route::get('/authors/{id}/books' , function($id){
    $author = Author::with('books')->findOrFail($id);
    return response()->json($author->books);
 });
 /*=============================================================================*/

route::get('/books' , function(){
    return Book::all();
 });

 route::post('/books', function(StoreBookRequest  $req){
    $data = $req->validated();
    $book = new Book();
    $book->titulo = $data['titulo'];
    $book->autor_id = $data['autor_id'];
    $book->ano_publicacao = $data['ano_publicacao'];
    $book->paginas = $data['paginas'];
    $book->genero = $data['genero'];
    $book->disponivel = $data['disponivel'];
    $book->save();
    return response()->json($book,201);

 });

 route::get('/books/{id}' , function($id){
    return Book::findOrFail($id);
 });

  route::match(['put','patch'],'/books/{id}' , function(UpdateBookRequest $req,$id){
    $book = Book::findorFail($id);

    if(!$book){
        return response()->json(null,404);
    }

    $data = $req->validated();

    if(array_key_exists('titulo',$data)) $book->titulo = $data['titulo'];
    if(array_key_exists('autor_id',$data)) $book->autor_id = $data['autor_id'];
    if(array_key_exists('ano_publicacao',$data)) $book->ano_publicacao = $data['ano_publicacao'];
    if(array_key_exists('paginas',$data)) $book->paginas = $data['paginas'];
    if(array_key_exists('genero',$data)) $book->genero = $data['genero'];
    if(array_key_exists('disponivel',$data)) $book->disponivel = $data['disponivel'];
    $book->save();
    return response()->json($book);
 });

  route::delete('/books/{id}',function($id){
    $book = Book::findorFail($id);

    if(!$book){
        return response()->json(null,404);
    }

    $book->delete();
    return response()->noContent();
 });

