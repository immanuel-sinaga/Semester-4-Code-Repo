package main

import (
	"context"
	"net/http"
)

func checkFriends() {
	ctx, cancel := context.WithTimeout(context.Background(), 5*time.second)
    defer cancel()

	req, err := http.NewRequestWithContext(ctx, http.MethodGet, "")
}