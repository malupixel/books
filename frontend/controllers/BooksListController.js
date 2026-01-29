(function () {
  'use strict';

  angular
    .module('booksApp')
    .controller('BooksListController', ['BookApi', function (BookApi) {
      var vm = this;
      vm.books = [];
      vm.loading = true;
      vm.error = null;
      vm.placeholderImage = 'assets/placeholder.svg';

      vm.load = function () {
        vm.loading = true;
        vm.error = null;
        BookApi.list()
          .then(function (items) {
            vm.books = items;
          })
          .catch(function () {
            vm.error = 'Nie udało się pobrać listy książek.';
          })
          .finally(function () {
            vm.loading = false;
          });
      };

      vm.downloadJson = function () {
        window.open('/api/books', '_blank');
      };

      vm.getImageUrl = function (book) {
        if (!book || !book.imageLink) {
          return vm.placeholderImage;
        }
        if (/^https?:\/\//i.test(book.imageLink)) {
          return book.imageLink;
        }
        var name = String(book.imageLink).replace(/^image\//, '');
        return '/api/books/image/' + encodeURIComponent(name);
      };

      vm.load();
    }]);
})();
