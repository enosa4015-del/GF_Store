<?php
namespace App\Http\Controllers;

abstract class Controller
{
    protected function success(string $message)
    {
        return redirect()->back()->with('success', $message);
    }

    protected function error(string $message)
    {
        return redirect()->back()->with('error', $message);
    }

    protected function flash(string $key, string $message)
    {
        session()->flash($key, $message);
        return $this;
    }
}
