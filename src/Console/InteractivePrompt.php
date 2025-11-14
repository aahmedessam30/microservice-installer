<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Console;

use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Helper\QuestionHelper;

/**
 * Interactive Prompt Utility
 * 
 * Provides interactive prompts for user input with validation.
 */
final class InteractivePrompt
{
    private InputInterface $input;
    private OutputInterface $output;
    private QuestionHelper $helper;

    public function __construct(InputInterface $input, OutputInterface $output, QuestionHelper $helper)
    {
        $this->input = $input;
        $this->output = $output;
        $this->helper = $helper;
    }

    /**
     * Ask a question with optional default value
     */
    public function ask(string $question, ?string $default = null): ?string
    {
        $questionObj = new Question(
            Color::cyan("? ") . $question . ($default ? Color::gray(" ({$default})") : '') . ': ',
            $default
        );

        return $this->helper->ask($this->input, $this->output, $questionObj);
    }

    /**
     * Ask a question with validation
     * 
     * @param callable $validator Function that throws exception if invalid
     */
    public function askWithValidation(string $question, callable $validator, ?string $default = null): string
    {
        $questionObj = new Question(
            Color::cyan("? ") . $question . ($default ? Color::gray(" ({$default})") : '') . ': ',
            $default
        );

        $questionObj->setValidator($validator);
        $questionObj->setMaxAttempts(3);

        return $this->helper->ask($this->input, $this->output, $questionObj);
    }

    /**
     * Ask a choice question
     * 
     * @param array<string> $choices
     */
    public function choice(string $question, array $choices, string $default): string
    {
        $questionObj = new ChoiceQuestion(
            Color::cyan("? ") . $question . ': ',
            $choices,
            $default
        );

        return $this->helper->ask($this->input, $this->output, $questionObj);
    }

    /**
     * Ask a yes/no confirmation
     */
    public function confirm(string $question, bool $default = true): bool
    {
        $questionObj = new ConfirmationQuestion(
            Color::cyan("? ") . $question . ($default ? ' (Y/n): ' : ' (y/N): '),
            $default
        );

        return $this->helper->ask($this->input, $this->output, $questionObj);
    }

    /**
     * Ask for service name with validation
     */
    public function askServiceName(?string $default = null): string
    {
        return $this->askWithValidation(
            'Enter service name',
            function (?string $answer): string {
                if (empty($answer)) {
                    throw new \RuntimeException('Service name cannot be empty.');
                }

                if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $answer)) {
                    throw new \RuntimeException(
                        'Service name must be lowercase, contain only letters, numbers, and hyphens, ' .
                            'and cannot start or end with a hyphen.'
                    );
                }

                return $answer;
            },
            $default
        );
    }

    /**
     * Ask for port number with validation
     */
    public function askPort(?int $default = null): int
    {
        return (int) $this->askWithValidation(
            'Enter port number',
            function (?string $answer): string {
                if (empty($answer)) {
                    throw new \RuntimeException('Port number cannot be empty.');
                }

                if (!is_numeric($answer)) {
                    throw new \RuntimeException('Port must be a number.');
                }

                $port = (int) $answer;

                if ($port < 1024 || $port > 65535) {
                    throw new \RuntimeException('Port must be between 1024 and 65535.');
                }

                return $answer;
            },
            $default !== null ? (string) $default : null
        );
    }
}
