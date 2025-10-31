<?php

namespace DMT\Test\Insolvency\Soap\Request;

use DateTime;
use DMT\CommandBus\Validator\ValidationException;
use DMT\CommandBus\Validator\ValidationMiddleware;
use DMT\Insolvency\Soap\Request\SearchByDate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SearchByDateTest extends TestCase
{
    #[DataProvider(methodName: 'provideRequest')]
    public function testValidation(SearchByDate $request): void
    {
        $this->expectException(ValidationException::class);

        $validation = new ValidationMiddleware();
        $validation->execute($request, function (): void {
        });
    }

    public static function provideRequest(): iterable
    {
        $requests = [
            'empty request' => [],
            'empty date'    => ['date' => null, 'court' => '41'],
            'empty court'   => ['date' => '2021-05-10', 'court' => null],
            'illegal court' => ['date' => '2021-05-10', 'court' => '432'],
            'unknown publication type' => ['date' => '2021-05-10', 'court' => '02', 'pubType' => ['?']],
        ];

        foreach ($requests as $request) {
            yield [self::getRequest($request)];
        }
    }

    protected static function getRequest(array $requestData): SearchByDate
    {
        $request = new SearchByDate();
        foreach ($requestData as $property => $value) {
            if ($property === 'date' && $value) {
                $value = new DateTime($value);
            }
            $request->{$property} = $value;
        }
        return $request;
    }
}
