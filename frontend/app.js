(function () {
  'use strict';

  angular
    .module('booksApp', ['ngRoute'])
    .config(['$routeProvider', function ($routeProvider) {
      $routeProvider
        .when('/books', {
          templateUrl: 'views/books-list.html',
          controller: 'BooksListController',
          controllerAs: 'vm'
        })
        .when('/books/new', {
          templateUrl: 'views/book-create.html',
          controller: 'BookCreateController',
          controllerAs: 'vm'
        })
        .otherwise({
          redirectTo: '/books'
        });
    }]);
})();
