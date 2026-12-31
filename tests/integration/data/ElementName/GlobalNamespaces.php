<?php

namespace Foo {
    class InFoo
    {
    }
}

namespace {
    class InGlobal
    {
    }
}

namespace {
    class InSecondGlobal
    {
        public function method(): void
        {
        }
    }
}
