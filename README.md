All request URLs are relative to: https://github.com/dkiewel-cmd/Kiewel_INF653_Midterm_Project

Quotes (/quotes/)
Method	Endpoint	            Description
GET	    /quotes/	            Retrieve all quotes.
GET	    /quotes/?id=X	        Retrieve a specific quote by ID.
GET	    /quotes/?author_id=X	Filter quotes by a specific author.
POST	/quotes/	            Create a quote (Requires: quote, author_id, category_id).
PUT	    /quotes/	            Update a quote (Requires: id, quote, author_id, category_id).
DELETE	/quotes/	            Delete a quote (Requires: id in JSON body).


Authors (/authors/)

Method	Endpoint	            Description
GET	    /authors/	            List all authors.
GET	    /authors/?id=X	        Get a specific author.
POST	/authors/	            Add a new author (Requires: author name).


Categories (/categories/)

Method	Endpoint	            Description
GET	    /categories/	        List all categories.
GET	    /categories/?id=X	    Get a specific category.
POST	/categories/	        Add a new category (Requires: category name).


Error Handling

The API returns specific JSON messages for common errors:
{ "message": "No Quotes Found" } - Returned when a query yields no results.
{ "message": "author_id Not Found" } - Returned when an author ID does not exist in the database.
{ "message": "Missing Required Parameters" } - Returned when a POST or PUT request is missing data.
